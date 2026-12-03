<?php

namespace Modules\Tiers\Enums;

use Illuminate\Support\Carbon;

enum Periodicite: string
{
    case Mensuelle = 'mensuelle';
    case Trimestrielle = 'trimestrielle';
    case Semestrielle = 'semestrielle';
    case Annuelle = 'annuelle';
    case Ponctuelle = 'ponctuelle';

    public function libelle(): string
    {
        return match ($this) {
            self::Mensuelle => 'Mensuelle',
            self::Trimestrielle => 'Trimestrielle',
            self::Semestrielle => 'Semestrielle',
            self::Annuelle => 'Annuelle',
            self::Ponctuelle => 'Ponctuelle',
        };
    }

    /**
     * Échéance suivante, ou null pour une mission ponctuelle.
     */
    public function suivante(Carbon $echeance): ?Carbon
    {
        return match ($this) {
            self::Mensuelle => $echeance->copy()->addMonthNoOverflow(),
            self::Trimestrielle => $echeance->copy()->addMonthsNoOverflow(3),
            self::Semestrielle => $echeance->copy()->addMonthsNoOverflow(6),
            self::Annuelle => $echeance->copy()->addYearNoOverflow(),
            self::Ponctuelle => null,
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $p): array => [$p->value => $p->libelle()])->all();
    }
}
