<?php

namespace Modules\Administration\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Modules\Core\Models\Mesure;

/**
 * Temps de réponse : pages, moteur IA, voix et relève des courriels.
 */
class PerformancesController extends Controller
{
    /** @var array<string, string> */
    private const PERIODES = ['24h' => '24 heures', '7j' => '7 jours', '14j' => '14 jours'];

    public function __invoke(Request $request): View
    {
        $periode = array_key_exists((string) $request->query('periode'), self::PERIODES) ? (string) $request->query('periode') : '24h';
        $depuis = match ($periode) {
            '7j' => now()->subDays(7),
            '14j' => now()->subDays(14),
            default => now()->subDay(),
        };

        $mesures = Mesure::query()->where('created_at', '>=', $depuis)->get(['type', 'libelle', 'duree_ms', 'succes', 'statut', 'created_at']);

        $parType = collect(Mesure::LIBELLES_TYPES)->map(fn (string $libelle, string $type): array => [
            'libelle' => $libelle,
            ...$this->statistiques($mesures->where('type', $type)),
        ]);

        $plusLentes = $mesures->groupBy(fn (Mesure $m): string => $m->type.'|'.$m->libelle)
            ->map(fn (Collection $groupe): array => [
                'type' => Mesure::LIBELLES_TYPES[$groupe->first()->type] ?? $groupe->first()->type,
                'libelle' => $groupe->first()->libelle,
                ...$this->statistiques($groupe),
            ])
            ->sortByDesc('p95')
            ->take(12)
            ->values();

        return view('administration::pages.performances', [
            'periode' => $periode,
            'periodes' => self::PERIODES,
            'parType' => $parType,
            'plusLentes' => $plusLentes,
            'echecs' => $mesures->where('succes', false)->sortByDesc('created_at')->take(15)->values(),
        ]);
    }

    /**
     * @param  Collection<int, Mesure>  $mesures
     * @return array{nombre: int, moyenne: ?int, p95: ?int, max: ?int, echecs: int}
     */
    private function statistiques(Collection $mesures): array
    {
        $durees = $mesures->pluck('duree_ms')->sort()->values();
        $nombre = $durees->count();

        return [
            'nombre' => $nombre,
            'moyenne' => $nombre ? (int) round($durees->avg()) : null,
            'p95' => $nombre ? (int) $durees[max(0, (int) ceil($nombre * 0.95) - 1)] : null,
            'max' => $nombre ? (int) $durees->last() : null,
            'echecs' => $mesures->where('succes', false)->count(),
        ];
    }
}
