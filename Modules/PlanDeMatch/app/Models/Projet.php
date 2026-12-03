<?php

namespace Modules\PlanDeMatch\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Modules\Core\Casts\DateSimple;
use Modules\Core\Enums\Pole;
use Modules\PlanDeMatch\Concerns\Historise;

/**
 * @property int $id
 * @property Pole $pole
 * @property string $intitule
 * @property ?string $prochaine_action
 * @property ?Carbon $prochaine_action_le
 * @property string $etat
 */
class Projet extends Model
{
    use Historise;

    /** Au plus trois projets actifs par domaine (cahier §16). */
    public const MAX_ACTIFS_PAR_POLE = 3;

    public const ETATS = ['idee' => 'Idée', 'actif' => 'Actif', 'en_pause' => 'En pause', 'termine' => 'Terminé', 'abandonne' => 'Abandonné'];

    protected $table = 'projets';

    protected $fillable = ['objectif_id', 'pole', 'intitule', 'prochaine_action', 'prochaine_action_le', 'responsable', 'budget', 'etat'];

    protected $attributes = ['etat' => 'idee'];

    protected function casts(): array
    {
        return ['pole' => Pole::class, 'prochaine_action_le' => DateSimple::class, 'budget' => 'integer'];
    }

    /**
     * @return BelongsTo<Objectif, $this>
     */
    public function objectif(): BelongsTo
    {
        return $this->belongsTo(Objectif::class);
    }

    /**
     * Vert : prochaine action datée à venir. Orange : projet actif sans prochaine action datée. Rouge : action dépassée.
     */
    public function signal(): string
    {
        if ($this->etat !== 'actif') {
            return 'neutre';
        }
        if (! $this->prochaine_action || ! $this->prochaine_action_le) {
            return 'orange';
        }

        return $this->prochaine_action_le->lt(today()) ? 'rouge' : 'vert';
    }

    public static function placeDisponible(Pole $pole, ?int $saufId = null): bool
    {
        return static::query()->where('pole', $pole)->where('etat', 'actif')
            ->when($saufId, fn ($q) => $q->whereKeyNot($saufId))
            ->count() < self::MAX_ACTIFS_PAR_POLE;
    }
}
