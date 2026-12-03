<?php

namespace Modules\Finances\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Modules\Core\Casts\DateSimple;
use Modules\Finances\Enums\Nature;
use Modules\Finances\Enums\Sens;

/**
 * @property int $id
 * @property int $compte_id
 * @property Carbon $date
 * @property Sens $sens
 * @property int $montant
 * @property ?string $poste
 * @property ?string $tiers
 * @property Nature $nature
 * @property ?string $type_financement
 * @property ?string $transfert
 * @property bool $valide
 * @property-read Compte $compte
 */
class Mouvement extends Model
{
    protected $table = 'mouvements';

    protected $fillable = [
        'compte_id', 'date', 'sens', 'montant', 'poste', 'tiers', 'piece', 'nature',
        'type_financement', 'transfert', 'valide', 'note',
    ];

    protected $attributes = ['nature' => 'operation', 'valide' => true];

    protected function casts(): array
    {
        return [
            'date' => DateSimple::class,
            'sens' => Sens::class,
            'nature' => Nature::class,
            'montant' => 'integer',
            'valide' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Compte, $this>
     */
    public function compte(): BelongsTo
    {
        return $this->belongsTo(Compte::class);
    }

    public function montantSigne(): int
    {
        return $this->montant * $this->sens->signe();
    }
}
