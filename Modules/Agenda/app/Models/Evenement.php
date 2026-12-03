<?php

namespace Modules\Agenda\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Modules\Agenda\Database\Factories\EvenementFactory;
use Modules\Core\Enums\Pole;

/**
 * @property int $id
 * @property string $titre
 * @property Pole $pole
 * @property Carbon $debut_at
 * @property ?Carbon $fin_at
 * @property bool $toute_journee
 * @property ?string $lieu
 * @property bool $creneau_protege
 * @property ?string $google_event_id
 */
class Evenement extends Model
{
    /** @use HasFactory<EvenementFactory> */
    use HasFactory;

    protected $table = 'evenements';

    protected $fillable = [
        'titre', 'pole', 'debut_at', 'fin_at', 'toute_journee', 'lieu', 'description',
        'creneau_protege', 'source', 'google_event_id', 'synchronise_at',
    ];

    protected function casts(): array
    {
        return [
            'pole' => Pole::class,
            'debut_at' => 'datetime',
            'fin_at' => 'datetime',
            'toute_journee' => 'boolean',
            'creneau_protege' => 'boolean',
            'synchronise_at' => 'datetime',
        ];
    }

    protected static function newFactory(): EvenementFactory
    {
        return EvenementFactory::new();
    }

    #[Scope]
    protected function entre(Builder $query, Carbon $debut, Carbon $fin): void
    {
        $query->where('debut_at', '<=', $fin)
            ->where(fn (Builder $q) => $q->where('fin_at', '>=', $debut)->orWhere(fn (Builder $q2) => $q2->whereNull('fin_at')->where('debut_at', '>=', $debut)))
            ->orderBy('debut_at');
    }

    public function finEffective(): Carbon
    {
        return $this->fin_at ?? $this->debut_at->copy()->addHour();
    }

    /**
     * Événements protégés qui chevauchent la plage donnée (cahier §8 : créneaux fixes protégés).
     *
     * @return Collection<int, self>
     */
    public static function conflitsProteges(Carbon $debut, Carbon $fin, ?int $saufId = null)
    {
        return static::query()
            ->where('creneau_protege', true)
            ->when($saufId, fn ($q) => $q->whereKeyNot($saufId))
            ->where('debut_at', '<', $fin)
            ->where(fn (Builder $q) => $q->where('fin_at', '>', $debut)->orWhereNull('fin_at'))
            ->get()
            ->filter(fn (self $e) => $e->finEffective()->gt($debut));
    }
}
