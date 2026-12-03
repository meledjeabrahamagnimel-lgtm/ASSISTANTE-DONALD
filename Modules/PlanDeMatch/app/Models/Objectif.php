<?php

namespace Modules\PlanDeMatch\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\Casts\DateSimple;
use Modules\Core\Enums\Pole;
use Modules\PlanDeMatch\Concerns\Historise;

/**
 * @property int $id
 * @property Pole $pole
 * @property string $intitule
 * @property ?string $indicateur
 * @property string $etat
 */
class Objectif extends Model
{
    use Historise;

    protected $table = 'objectifs';

    protected $fillable = ['pole', 'intitule', 'indicateur', 'echeance', 'etat'];

    protected $attributes = ['etat' => 'en_cours'];

    public const ETATS = ['en_cours' => 'En cours', 'atteint' => 'Atteint', 'revise' => 'Révisé', 'abandonne' => 'Abandonné'];

    protected function casts(): array
    {
        return ['pole' => Pole::class, 'echeance' => DateSimple::class];
    }

    /**
     * @return HasMany<Projet, $this>
     */
    public function projets(): HasMany
    {
        return $this->hasMany(Projet::class);
    }
}
