<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Temps de réponse de la plateforme (pages, moteur IA, voix, relève des
 * courriels), consultés par le super administrateur. Conservés 14 jours.
 *
 * @property int $id
 * @property string $type
 * @property string $libelle
 * @property int $duree_ms
 * @property bool $succes
 * @property ?int $statut
 */
class Mesure extends Model
{
    use Prunable;

    public const UPDATED_AT = null;

    public const LIBELLES_TYPES = [
        'page' => 'Pages de l’application',
        'moteur' => 'Moteur IA (Claude)',
        'voix' => 'Voix (ElevenLabs)',
        'courriels' => 'Relève des courriels',
        'agent' => 'Agent (travaux longs)',
    ];

    protected $fillable = ['type', 'libelle', 'duree_ms', 'succes', 'statut'];

    protected function casts(): array
    {
        return ['duree_ms' => 'integer', 'succes' => 'boolean', 'statut' => 'integer'];
    }

    /**
     * Enregistre une mesure sans jamais interrompre l'action mesurée.
     */
    public static function noter(string $type, string $libelle, float $debut, bool $succes = true, ?int $statut = null): void
    {
        try {
            static::query()->create([
                'type' => $type,
                'libelle' => mb_substr($libelle, 0, 120),
                'duree_ms' => (int) round((microtime(true) - $debut) * 1000),
                'succes' => $succes,
                'statut' => $statut,
            ]);
        } catch (Throwable $exception) {
            Log::debug('Mesure non enregistrée', ['message' => $exception->getMessage()]);
        }
    }

    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<', now()->subDays(14));
    }
}
