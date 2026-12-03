<?php

namespace Modules\Finances\Enums;

/**
 * Postes budgétaires proposés par le cahier des charges (§10), à ajuster.
 */
final class Postes
{
    /** @var array<string, array<string, list<string>>> */
    public const LISTE = [
        'cabinet' => [
            'encaissement' => [
                'Honoraires de tenue comptable', 'Missions fiscales et sociales', "Créations d'entreprise",
                'États financiers et visas refacturés', 'Formations', 'Autres produits',
            ],
            'decaissement' => [
                'Salaires et charges sociales (CNPS)', 'Loyer du local', 'Électricité, eau, internet, téléphone',
                "Honoraires de visa de l'Expert", 'Transport et carburant', 'Fournitures et logiciels',
                'Impôts et taxes', "Remboursement d'emprunt", 'Investissements',
            ],
        ],
        'perso' => [
            'encaissement' => ['Rémunération du cabinet', 'Autres revenus'],
            'decaissement' => [
                'Loyer', 'Scolarité des enfants', 'Marché et alimentation', 'Transport', 'Santé', 'Église',
                'Sorties et cadeaux', 'Épargne', 'Projets', 'Études',
            ],
        ],
    ];

    /**
     * @return list<string>
     */
    public static function pour(string $perimetre, ?string $sens = null): array
    {
        $postes = self::LISTE[$perimetre] ?? [];

        return $sens ? ($postes[$sens] ?? []) : array_values(array_merge(...array_values($postes)));
    }
}
