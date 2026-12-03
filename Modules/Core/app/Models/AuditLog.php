<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Journal d'audit : tout ce que Donalde fait est tracé (cahier §24).
 */
class AuditLog extends Model
{
    protected $table = 'journal_audit';

    protected $fillable = ['user_id', 'acteur', 'action', 'cible_type', 'cible_id', 'details'];

    protected function casts(): array
    {
        return ['details' => 'array'];
    }

    /**
     * @param  array<string, mixed>  $details
     */
    public static function noter(string $action, ?Model $cible = null, array $details = [], string $acteur = 'utilisateur'): self
    {
        return static::query()->create([
            'user_id' => auth()->id(),
            'acteur' => $acteur,
            'action' => $action,
            'cible_type' => $cible?->getMorphClass(),
            'cible_id' => $cible?->getKey(),
            'details' => $details,
        ]);
    }
}
