<?php

namespace Modules\Tiers\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Core\Models\AuditLog;
use Modules\Tiers\Enums\StatutMission;
use Modules\Tiers\Enums\TypeMission;
use Modules\Tiers\Http\Requests\EnregistrerMission;
use Modules\Tiers\Models\Mission;
use Modules\Tiers\Models\Tiers;

/**
 * Portefeuille de missions du cabinet : comptabilité, fiscalité, audit… par client.
 */
class MissionsController extends Controller
{
    public function index(Request $request): View
    {
        $filtres = $request->validate([
            'type' => ['nullable', Rule::enum(TypeMission::class)],
            'statut' => ['nullable', Rule::in([...array_keys(StatutMission::options()), 'actives', 'toutes'])],
            'echeance' => ['nullable', Rule::in(['retard', '7', '30'])],
        ]);
        $statut = $filtres['statut'] ?? 'actives';

        $missions = Mission::query()
            ->with(['tiers:id,raison_sociale,sigle', 'responsable:id,name'])
            ->when($filtres['type'] ?? null, fn ($q, $type) => $q->where('type', $type))
            ->when($statut === 'actives', fn ($q) => $q->actives())
            ->when(! in_array($statut, ['actives', 'toutes'], true), fn ($q) => $q->where('statut', $statut))
            ->when(($filtres['echeance'] ?? null) === 'retard', fn ($q) => $q->echeantAvant(today()->subDay()))
            ->when(in_array($filtres['echeance'] ?? null, ['7', '30'], true), fn ($q) => $q->echeantAvant(today()->addDays((int) $filtres['echeance'])))
            ->orderByRaw('prochaine_echeance is null')
            ->orderBy('prochaine_echeance')
            ->paginate(30)
            ->withQueryString();

        $actives = Mission::query()->toBase()->whereIn('statut', [StatutMission::EnCours->value, StatutMission::Proposee->value]);

        return view('tiers::pages.missions', [
            'missions' => $missions,
            'filtres' => $filtres + ['statut' => $statut],
            'parType' => (clone $actives)->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type'),
            'enRetard' => Mission::query()->echeantAvant(today()->subDay())->count(),
            'honoraires' => (int) (clone $actives)->where('statut', StatutMission::EnCours->value)->sum('honoraires'),
        ]);
    }

    public function store(EnregistrerMission $request, Tiers $tiers): RedirectResponse
    {
        $mission = $tiers->missions()->create($request->validated());
        AuditLog::noter('mission.creee', $mission, ['tiers' => $tiers->raison_sociale]);

        return redirect()->route('tiers.show', $tiers)->with('succes', 'Mission « '.$mission->titre().' » ajoutée.');
    }

    public function edit(Mission $mission): View
    {
        return view('tiers::pages.mission', [
            'mission' => $mission->load('tiers'),
            'responsables' => $this->responsables(),
        ]);
    }

    public function update(EnregistrerMission $request, Mission $mission): RedirectResponse
    {
        $mission->update($request->validated());
        AuditLog::noter('mission.modifiee', $mission);

        return redirect()->route('tiers.show', $mission->tiers_id)->with('succes', 'Mission mise à jour.');
    }

    public function traiterEcheance(Mission $mission): RedirectResponse
    {
        $libelle = $mission->echeance_libelle ?: 'Échéance';
        $mission->traiterEcheance();
        AuditLog::noter('mission.echeance_traitee', $mission);

        return back()->with('succes', $mission->prochaine_echeance
            ? "{$libelle} traitée. Prochaine échéance le {$mission->prochaine_echeance->format('d/m/Y')}."
            : "{$libelle} traitée.");
    }

    public function destroy(Mission $mission): RedirectResponse
    {
        AuditLog::noter('mission.supprimee', $mission, ['titre' => $mission->titre()]);
        $mission->delete();

        return redirect()->route('tiers.show', $mission->tiers_id)->with('succes', 'Mission supprimée.');
    }

    /**
     * @return array<int|string, string>
     */
    public static function responsables(): array
    {
        return ['' => '—'] + User::query()->where('actif', true)->orderBy('name')->pluck('name', 'id')->all();
    }
}
