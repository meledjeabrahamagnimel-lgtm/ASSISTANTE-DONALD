<?php

namespace Modules\Tiers\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Modules\Tiers\Database\Factories\MissionFactory;
use Modules\Tiers\Enums\Periodicite;
use Modules\Tiers\Enums\StatutMission;
use Modules\Tiers\Enums\TypeMission;

/**
 * Mission suivie par le cabinet pour un client : tenue comptable, déclarations
 * fiscales, audit, paie…
 *
 * @property int $id
 * @property int $tiers_id
 * @property TypeMission $type
 * @property ?string $intitule
 * @property StatutMission $statut
 * @property ?int $exercice
 * @property Periodicite $periodicite
 * @property ?int $honoraires
 * @property ?Carbon $prochaine_echeance
 * @property ?string $echeance_libelle
 * @property ?int $responsable_id
 */
class Mission extends Model
{
    /** @use HasFactory<MissionFactory> */
    use HasFactory;

    protected $fillable = [
        'type', 'intitule', 'statut', 'exercice', 'periodicite', 'honoraires',
        'prochaine_echeance', 'echeance_libelle', 'responsable_id', 'debut', 'fin', 'notes',
    ];

    protected $attributes = ['statut' => 'en_cours', 'periodicite' => 'annuelle'];

    protected function casts(): array
    {
        return [
            'type' => TypeMission::class,
            'statut' => StatutMission::class,
            'periodicite' => Periodicite::class,
            'exercice' => 'integer',
            'honoraires' => 'integer',
            'prochaine_echeance' => 'date',
            'debut' => 'date',
            'fin' => 'date',
        ];
    }

    protected static function newFactory(): MissionFactory
    {
        return MissionFactory::new();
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
    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    /**
     * @param  Builder<self>  $requete
     */
    public function scopeActives(Builder $requete): void
    {
        $requete->whereIn('statut', [StatutMission::EnCours, StatutMission::Proposee]);
    }

    /**
     * Missions actives dont l'échéance tombe avant la date donnée (retards compris).
     *
     * @param  Builder<self>  $requete
     */
    public function scopeEcheantAvant(Builder $requete, Carbon $limite): void
    {
        $requete->where('statut', StatutMission::EnCours)
            ->whereNotNull('prochaine_echeance')
            ->whereDate('prochaine_echeance', '<=', $limite);
    }

    public function titre(): string
    {
        return $this->intitule ?: $this->type->libelle().($this->exercice ? ' '.$this->exercice : '');
    }

    public function enRetard(): bool
    {
        return $this->statut === StatutMission::EnCours
            && $this->prochaine_echeance !== null
            && $this->prochaine_echeance->lt(today());
    }

    /**
     * Marque l'échéance en cours comme traitée : passe à la suivante selon la
     * périodicité, ou termine une mission ponctuelle.
     */
    public function traiterEcheance(): void
    {
        $suivante = $this->prochaine_echeance ? $this->periodicite->suivante($this->prochaine_echeance) : null;

        $this->prochaine_echeance = $suivante;
        if ($suivante === null && $this->periodicite === Periodicite::Ponctuelle) {
            $this->statut = StatutMission::Terminee;
            $this->fin ??= today();
        }
        $this->save();
    }
}
