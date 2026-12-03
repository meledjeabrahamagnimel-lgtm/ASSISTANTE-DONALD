<?php

namespace Modules\PlanDeMatch\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Core\Enums\Pole;
use Modules\Core\Models\AuditLog;
use Modules\PlanDeMatch\Models\Objectif;
use Modules\PlanDeMatch\Models\Projet;
use Modules\PlanDeMatch\Models\Routine;

class PlanDeMatchController extends Controller
{
    public function index(): View
    {
        $routines = Routine::query()->orderByRaw("case etat when 'ancree' then 0 when 'en_test' then 1 else 2 end")->orderBy('heure_debut')->get();

        return view('plandematch::pages.index', [
            'objectifs' => Objectif::query()->with('projets')->orderBy('pole')->get()->groupBy(fn (Objectif $o) => $o->pole->value),
            'projets' => Projet::query()->orderByRaw("case etat when 'actif' then 0 when 'idee' then 1 when 'en_pause' then 2 else 3 end")->orderBy('prochaine_action_le')->get(),
            'routines' => $routines,
            'chaines' => $routines->mapWithKeys(fn (Routine $r) => [$r->id => $r->chaine()]),
        ]);
    }

    public function storeObjectif(Request $request): RedirectResponse
    {
        $objectif = Objectif::query()->create($request->validate([
            'pole' => ['required', Rule::enum(Pole::class)],
            'intitule' => ['required', 'string', 'max:255'],
            'indicateur' => ['nullable', 'string', 'max:255'],
            'echeance' => ['nullable', 'date'],
        ]));
        AuditLog::noter('objectif.cree', $objectif);

        return back()->with('succes', 'Objectif ajouté.');
    }

    public function storeProjet(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'pole' => ['required', Rule::enum(Pole::class)],
            'intitule' => ['required', 'string', 'max:255'],
            'objectif_id' => ['nullable', 'exists:objectifs,id'],
            'prochaine_action' => ['nullable', 'string', 'max:255'],
            'prochaine_action_le' => ['nullable', 'date'],
            'responsable' => ['nullable', 'string', 'max:255'],
            'budget' => ['nullable', 'integer', 'min:0'],
            'etat' => ['required', Rule::in(array_keys(Projet::ETATS))],
        ]);

        if ($donnees['etat'] === 'actif' && ! Projet::placeDisponible(Pole::from($donnees['pole']))) {
            $donnees['etat'] = 'idee';
            $message = 'Déjà '.Projet::MAX_ACTIFS_PAR_POLE.' projets actifs dans ce domaine : le projet attend en « idée » qu\'une place se libère.';
        }

        $projet = Projet::query()->create($donnees);
        AuditLog::noter('projet.cree', $projet);

        return back()->with(isset($message) ? 'alerte' : 'succes', $message ?? 'Projet ajouté.');
    }

    public function updateProjet(Request $request, Projet $projet): RedirectResponse
    {
        $donnees = $request->validate([
            'prochaine_action' => ['nullable', 'string', 'max:255'],
            'prochaine_action_le' => ['nullable', 'date'],
            'etat' => ['required', Rule::in(array_keys(Projet::ETATS))],
            'raison' => ['nullable', 'string', 'max:255'],
        ]);

        if ($donnees['etat'] === 'actif' && $projet->etat !== 'actif' && ! Projet::placeDisponible($projet->pole, $projet->id)) {
            return back()->with('alerte', 'Trois projets actifs au plus par domaine. Mettez-en un en pause d\'abord.');
        }

        $projet->avecRaison($donnees['raison'] ?? null)->update(collect($donnees)->except('raison')->all());
        AuditLog::noter('projet.modifie', $projet);

        return back()->with('succes', 'Projet mis à jour.');
    }

    public function storeRoutine(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'pole' => ['required', Rule::enum(Pole::class)],
            'intitule' => ['required', 'string', 'max:255'],
            'frequence' => ['required', 'in:quotidienne,hebdomadaire'],
            'jours' => ['nullable', 'array'],
            'jours.*' => ['integer', 'between:1,7'],
            'heure_debut' => ['nullable', 'date_format:H:i'],
            'heure_fin' => ['nullable', 'date_format:H:i', 'after:heure_debut'],
        ]);

        $etat = Routine::query()->where('etat', 'en_test')->exists() ? 'suspendue' : 'en_test';
        $routine = Routine::query()->create($donnees + ['etat' => $etat, 'demarree_le' => today()]);
        AuditLog::noter('routine.creee', $routine);

        return back()->with(
            $etat === 'en_test' ? 'succes' : 'alerte',
            $etat === 'en_test' ? 'Routine lancée pour 30 jours de test.' : 'Une routine est déjà en test : celle-ci attend son tour (suspendue). Une pièce à la fois.'
        );
    }

    public function pointer(Request $request, Routine $routine): RedirectResponse
    {
        $jour = today();
        $fait = ! $routine->estFaiteLe($jour);
        $routine->pointer($jour, $fait, $request->has('action_reelle') ? $request->boolean('action_reelle') : null);
        AuditLog::noter('routine.pointee', $routine, ['fait' => $fait]);

        return back()->with('succes', $fait ? 'Chaîne : '.$routine->chaine().' jour(s). Ne la brisez pas.' : 'Pointage retiré.');
    }

    public function updateRoutine(Request $request, Routine $routine): RedirectResponse
    {
        $donnees = $request->validate([
            'etat' => ['required', Rule::in(array_keys(Routine::ETATS))],
            'raison' => ['nullable', 'string', 'max:255'],
        ]);

        if ($donnees['etat'] === 'en_test' && Routine::query()->whereKeyNot($routine->id)->where('etat', 'en_test')->exists()) {
            return back()->with('alerte', 'Une seule routine en test à la fois.');
        }

        $routine->avecRaison($donnees['raison'] ?? null)->update(['etat' => $donnees['etat']]);

        return back()->with('succes', 'Routine mise à jour.');
    }
}
