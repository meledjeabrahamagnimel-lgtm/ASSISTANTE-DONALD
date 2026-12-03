<?php

namespace Modules\Core\Support;

/**
 * Formatage des montants en francs CFA.
 */
final class Fcfa
{
    public static function format(int|float|null $montant, bool $signe = false): string
    {
        $montant = (int) round((float) $montant);
        $texte = number_format(abs($montant), 0, ',', ' ').' FCFA';

        if ($montant < 0) {
            return '−'.$texte;
        }

        return ($signe && $montant > 0 ? '+' : '').$texte;
    }
}
