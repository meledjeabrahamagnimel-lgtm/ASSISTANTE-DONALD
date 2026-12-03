<?php

namespace Modules\Core\Support;

use Closure;

/**
 * Registre des panneaux de l'écran « Aujourd'hui ».
 *
 * Chaque module ajoute son panneau (vue + données) sans que le Core
 * ne dépende de lui : c'est ce qui garde l'application modulaire.
 */
class Panneaux
{
    /** @var array<string, array{vue: string, donnees: Closure, ordre: int, colonne: string}> */
    private array $panneaux = [];

    /**
     * @param  Closure(): array<string, mixed>  $donnees
     */
    public function ajouter(string $cle, string $vue, Closure $donnees, int $ordre = 50, string $colonne = 'principale'): void
    {
        $this->panneaux[$cle] = compact('vue', 'donnees', 'ordre', 'colonne');
    }

    /**
     * @return list<array{cle: string, vue: string, donnees: array<string, mixed>}>
     */
    public function rendre(string $colonne): array
    {
        $panneaux = array_filter($this->panneaux, fn (array $p): bool => $p['colonne'] === $colonne);
        uasort($panneaux, fn (array $a, array $b): int => $a['ordre'] <=> $b['ordre']);

        $resultat = [];
        foreach ($panneaux as $cle => $panneau) {
            $resultat[] = ['cle' => $cle, 'vue' => $panneau['vue'], 'donnees' => ($panneau['donnees'])()];
        }

        return $resultat;
    }
}
