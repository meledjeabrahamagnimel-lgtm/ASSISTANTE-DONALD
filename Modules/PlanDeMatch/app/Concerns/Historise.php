<?php

namespace Modules\PlanDeMatch\Concerns;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\PlanDeMatch\Models\Changement;

/**
 * Historise chaque changement : date, ancienne valeur, nouvelle, raison (cahier §16).
 *
 * La raison est passée via {@see self::avecRaison()} avant l'enregistrement.
 */
trait Historise
{
    private ?string $raisonDuChangement = null;

    public static function bootHistorise(): void
    {
        static::updated(function (self $modele): void {
            foreach ($modele->getChanges() as $champ => $nouvelle) {
                if (in_array($champ, ['updated_at', 'created_at'], true)) {
                    continue;
                }
                $modele->changements()->create([
                    'champ' => $champ,
                    'ancienne_valeur' => self::texte($modele->getOriginal($champ)),
                    'nouvelle_valeur' => self::texte($nouvelle),
                    'raison' => $modele->raisonDuChangement,
                ]);
            }
            $modele->raisonDuChangement = null;
        });
    }

    public function avecRaison(?string $raison): static
    {
        $this->raisonDuChangement = $raison;

        return $this;
    }

    /**
     * @return MorphMany<Changement, $this>
     */
    public function changements(): MorphMany
    {
        return $this->morphMany(Changement::class, 'element')->latest();
    }

    private static function texte(mixed $valeur): ?string
    {
        return match (true) {
            $valeur === null => null,
            $valeur instanceof \BackedEnum => (string) $valeur->value,
            $valeur instanceof \DateTimeInterface => $valeur->format('Y-m-d H:i'),
            is_array($valeur) => json_encode($valeur),
            default => (string) $valeur,
        };
    }
}
