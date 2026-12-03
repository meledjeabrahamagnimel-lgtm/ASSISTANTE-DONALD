<?php

namespace Modules\Tiers\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\Casts\DateSimple;

/**
 * Historique de la relation : appels, réunions, devis, factures, paiements.
 *
 * @property int $id
 * @property int $tiers_id
 * @property string $nature
 * @property string $resume
 * @property ?int $montant
 */
class Interaction extends Model
{
    protected $table = 'tiers_interactions';

    protected $fillable = ['tiers_id', 'date', 'nature', 'resume', 'montant', 'user_id'];

    protected function casts(): array
    {
        return ['date' => DateSimple::class, 'montant' => 'integer'];
    }

    /**
     * @return BelongsTo<Tiers, $this>
     */
    public function tiers(): BelongsTo
    {
        return $this->belongsTo(Tiers::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
