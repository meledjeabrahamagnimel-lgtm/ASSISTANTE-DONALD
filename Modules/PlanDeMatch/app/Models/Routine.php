<?php

namespace Modules\PlanDeMatch\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Modules\Core\Casts\DateSimple;
use Modules\Core\Enums\Pole;
use Modules\PlanDeMatch\Concerns\Historise;

/**
 * Habitude à jour et heure fixes, avec son compteur de chaîne (cahier §8 et §16).
 *
 * @property int $id
 * @property Pole $pole
 * @property string $intitule
 * @property string $frequence
 * @property ?array<int, int> $jours
 * @property ?string $heure_debut
 * @property ?string $heure_fin
 * @property string $etat
 * @property ?Carbon $demarree_le
 */
class Routine extends Model
{
    use Historise;

    /** Une routine passe « ancrée » après 30 jours de chaîne tenue. */
    public const JOURS_POUR_ANCRER = 30;

    public const ETATS = ['en_test' => 'En test (30 jours)', 'ancree' => 'Ancrée', 'suspendue' => 'Suspendue', 'arretee' => 'Arrêtée'];

    protected $table = 'routines';

    protected $fillable = ['pole', 'intitule', 'frequence', 'jours', 'heure_debut', 'heure_fin', 'etat', 'demarree_le'];

    protected $attributes = ['frequence' => 'quotidienne', 'etat' => 'en_test'];

    protected function casts(): array
    {
        return ['pole' => Pole::class, 'jours' => 'array', 'demarree_le' => DateSimple::class];
    }

    /**
     * @return HasMany<RoutinePointage, $this>
     */
    public function pointages(): HasMany
    {
        return $this->hasMany(RoutinePointage::class);
    }

    public function estPrevueLe(Carbon $jour): bool
    {
        if (in_array($this->etat, ['suspendue', 'arretee'], true)) {
            return false;
        }
        if ($this->demarree_le && $jour->lt($this->demarree_le)) {
            return false;
        }

        return $this->frequence === 'quotidienne' || in_array($jour->isoWeekday(), $this->jours ?? [], true);
    }

    /**
     * Nombre de jours prévus consécutifs tenus, en remontant depuis aujourd'hui
     * (aujourd'hui non encore pointé ne casse pas la chaîne).
     */
    public function chaine(?Carbon $aujourdhui = null): int
    {
        $jour = ($aujourdhui ?? today())->copy();
        $faits = $this->pointages()->where('fait', true)->where('jour', '<=', $jour->toDateString())
            ->pluck('jour')->map(fn ($j) => Carbon::parse($j)->toDateString())->flip();

        $chaine = 0;
        $premier = true;
        $limite = 400;

        while ($limite-- > 0) {
            if ($this->demarree_le && $jour->lt($this->demarree_le)) {
                break;
            }
            if ($this->estPrevueLe($jour)) {
                if ($faits->has($jour->toDateString())) {
                    $chaine++;
                } elseif (! $premier) {
                    break;
                }
            }
            $premier = false;
            $jour->subDay();
        }

        return $chaine;
    }

    /**
     * Vrai si le dernier jour prévu (avant aujourd'hui) a été manqué : alerte dès le premier jour manqué.
     */
    public function aManqueHier(?Carbon $aujourdhui = null): bool
    {
        $jour = ($aujourdhui ?? today())->copy()->subDay();
        for ($i = 0; $i < 7; $i++, $jour->subDay()) {
            if ($this->estPrevueLe($jour)) {
                return ! $this->pointages()->where('jour', $jour->toDateString())->where('fait', true)->exists();
            }
        }

        return false;
    }

    public function estFaiteLe(Carbon $jour): bool
    {
        return $this->pointages()->where('jour', $jour->toDateString())->where('fait', true)->exists();
    }

    public function pointer(Carbon $jour, bool $fait = true, ?bool $actionReelle = null): RoutinePointage
    {
        $pointage = $this->pointages()->updateOrCreate(['jour' => $jour->toDateString()], ['fait' => $fait, 'action_reelle' => $actionReelle]);

        if ($this->etat === 'en_test' && $this->chaine($jour) >= self::JOURS_POUR_ANCRER) {
            $this->avecRaison('30 jours de chaîne tenue')->update(['etat' => 'ancree']);
        }

        return $pointage;
    }

    public function creneau(): ?string
    {
        if (! $this->heure_debut) {
            return null;
        }

        return substr($this->heure_debut, 0, 5).($this->heure_fin ? '–'.substr($this->heure_fin, 0, 5) : '');
    }
}
