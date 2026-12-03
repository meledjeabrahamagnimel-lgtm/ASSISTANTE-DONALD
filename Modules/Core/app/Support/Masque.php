<?php

namespace Modules\Core\Support;

/**
 * Affichage masqué des données sensibles (numéros de compte, téléphones…).
 */
class Masque
{
    public static function numero(?string $valeur, int $visibles = 4): ?string
    {
        if ($valeur === null || $valeur === '') {
            return null;
        }

        $compact = preg_replace('/\s+/', '', $valeur) ?? '';

        return str_repeat('•', max(4, mb_strlen($compact) - $visibles)).' '.mb_substr($compact, -$visibles);
    }
}
