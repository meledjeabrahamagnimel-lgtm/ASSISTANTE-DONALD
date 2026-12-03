<?php

namespace Modules\Tiers\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Core\Models\AuditLog;
use Modules\Tiers\Enums\TypeMission;
use Modules\Tiers\Enums\TypeTiers;
use Modules\Tiers\Http\Requests\EnregistrerTiers;
use Modules\Tiers\Models\Tiers;

/**
 * Base clients et fournisseurs du cabinet.
 */
class TiersController extends Controller
{
    public function clients(Request $request): View
    {
        return $this->liste($request, TypeTiers::Client);
    }

    public function fournisseurs(Request $request): View
    {
        return $this->liste($request, TypeTiers::Fournisseur);
    }

    public function index(Request $request): View
    {
        return $this->liste($request, TypeTiers::tryFrom((string) $request->query('type')));
    }

    public function create(Request $request): View
    {
        return view('tiers::pages.formulaire', [
            'tiers' => new Tiers(['type' => TypeTiers::tryFrom((string) $request->query('type')) ?? TypeTiers::Client]),
        ]);
    }

    public function store(EnregistrerTiers $request): RedirectResponse
    {
        $tiers = Tiers::query()->create($request->validated());
        AuditLog::noter('tiers.cree', $tiers);

        return redirect()->route('tiers.show', $tiers)->with('succes', $tiers->type->libelle().' ajouté.');
    }

    public function show(Tiers $tiers): View
    {
        $tiers->load([
            'interactions' => fn ($q) => $q->with('utilisateur:id,name')->limit(50),
            'missions' => fn ($q) => $q->with('responsable:id,name')->orderByRaw("statut = 'terminee'")->orderBy('prochaine_echeance'),
        ]);

        return view('tiers::pages.show', [
            'tiers' => $tiers,
            'responsables' => MissionsController::responsables(),
            'cumul' => (int) $tiers->interactions()->toBase()->whereIn('nature', ['facture', 'paiement'])->sum('montant'),
        ]);
    }

    public function edit(Tiers $tiers): View
    {
        return view('tiers::pages.formulaire', compact('tiers'));
    }

    public function update(EnregistrerTiers $request, Tiers $tiers): RedirectResponse
    {
        $tiers->update($request->validated() + ['actif' => $request->boolean('actif')]);
        AuditLog::noter('tiers.modifie', $tiers);

        return redirect()->route('tiers.show', $tiers)->with('succes', 'Fiche mise à jour.');
    }

    public function destroy(Tiers $tiers): RedirectResponse
    {
        $type = $tiers->type;
        AuditLog::noter('tiers.supprime', $tiers, ['raison_sociale' => $tiers->raison_sociale]);
        $tiers->delete();

        return redirect()->route($type === TypeTiers::Fournisseur ? 'tiers.fournisseurs' : 'tiers.clients')->with('succes', 'Fiche supprimée.');
    }

    public function noterInteraction(Request $request, Tiers $tiers): RedirectResponse
    {
        $donnees = $request->validate([
            'date' => ['required', 'date'],
            'nature' => ['required', 'in:'.implode(',', array_keys(Tiers::NATURES))],
            'resume' => ['required', 'string', 'max:500'],
            'montant' => ['nullable', 'integer', 'min:0'],
        ]);

        $tiers->interactions()->create($donnees + ['user_id' => $request->user()->id]);

        return back()->with('succes', 'Interaction notée.');
    }

    private function liste(Request $request, ?TypeTiers $type): View
    {
        $recherche = trim((string) $request->query('q'));
        $statut = $request->query('statut', 'actifs');
        $mission = TypeMission::tryFrom((string) $request->query('mission'));

        $requete = Tiers::query()
            ->when($type, fn ($q) => $q->where('type', $type))
            ->when($statut === 'actifs', fn ($q) => $q->where('actif', true))
            ->when($statut === 'inactifs', fn ($q) => $q->where('actif', false))
            ->when($mission, fn ($q) => $q->whereHas('missions', fn ($m) => $m->actives()->where('type', $mission)))
            ->recherche($recherche);

        return view('tiers::pages.index', [
            'type' => $type,
            'recherche' => $recherche,
            'statut' => $statut,
            'mission' => $mission,
            'tiers' => $requete->withCount('interactions')->with(['missions' => fn ($q) => $q->actives()->select('id', 'tiers_id', 'type')])->orderBy('raison_sociale')->paginate(24)->withQueryString(),
            'compteurs' => Tiers::query()->toBase()->where('actif', true)->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type'),
        ]);
    }
}
