<?php

namespace Modules\Core\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use LogicException;

/**
 * Journal d'audit infalsifiable : chaque entrée porte l'empreinte SHA-256 de la
 * précédente (chaînage). Toute modification ou suppression a posteriori casse la
 * chaîne et est détectée par `php artisan donalde:audit:verifier`.
 */
class AuditLog extends Model
{
    protected $table = 'journal_audit';

    protected $fillable = ['user_id', 'acteur', 'action', 'cible_type', 'cible_id', 'details', 'ip', 'agent', 'empreinte_precedente', 'empreinte', 'created_at', 'updated_at'];

    protected function casts(): array
    {
        return ['details' => 'array'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Le journal d’audit est en écriture seule.'));
        static::deleting(fn () => throw new LogicException('Le journal d’audit est en écriture seule.'));
    }

    /**
     * @param  array<string, mixed>  $details
     */
    public static function noter(string $action, ?Model $cible = null, array $details = [], string $acteur = 'utilisateur'): self
    {
        $requete = app()->runningInConsole() ? null : request();

        return Cache::lock('donalde.journal_audit', 10)->block(5, function () use ($action, $cible, $details, $acteur, $requete): self {
            $entree = [
                'user_id' => auth()->id(),
                'acteur' => $acteur,
                'action' => $action,
                'cible_type' => $cible?->getMorphClass(),
                'cible_id' => $cible?->getKey(),
                'details' => $details,
                'ip' => $requete?->ip(),
                'agent' => $requete ? mb_substr((string) $requete->userAgent(), 0, 255) : null,
                'created_at' => now()->format('Y-m-d H:i:s'),
            ];
            $entree['empreinte_precedente'] = static::query()->latest('id')->value('empreinte');
            $entree['empreinte'] = static::calculerEmpreinte($entree);
            $entree['updated_at'] = $entree['created_at'];

            return static::query()->create($entree);
        });
    }

    /**
     * @param  array<string, mixed>  $entree
     */
    public static function calculerEmpreinte(array $entree): string
    {
        return hash('sha256', json_encode([
            $entree['empreinte_precedente'] ?? null,
            $entree['user_id'] ?? null,
            $entree['acteur'],
            $entree['action'],
            $entree['cible_type'] ?? null,
            $entree['cible_id'] === null ? null : (string) $entree['cible_id'],
            $entree['details'] ?? [],
            $entree['ip'] ?? null,
            (string) $entree['created_at'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }

    /**
     * Identifiant de la première entrée dont la chaîne est rompue, ou null si intègre.
     */
    public static function premiereRupture(): ?int
    {
        $precedente = null;
        foreach (static::query()->orderBy('id')->lazyById(500) as $entree) {
            if ($entree->empreinte === null) {
                continue;
            }

            $attendue = static::calculerEmpreinte([
                'empreinte_precedente' => $entree->empreinte_precedente,
                'user_id' => $entree->user_id,
                'acteur' => $entree->acteur,
                'action' => $entree->action,
                'cible_type' => $entree->cible_type,
                'cible_id' => $entree->cible_id,
                'details' => $entree->details ?? [],
                'ip' => $entree->ip,
                'created_at' => $entree->getRawOriginal('created_at'),
            ]);

            if ($entree->empreinte_precedente !== $precedente || ! hash_equals($attendue, $entree->empreinte)) {
                return $entree->id;
            }

            $precedente = $entree->empreinte;
        }

        return null;
    }
}
