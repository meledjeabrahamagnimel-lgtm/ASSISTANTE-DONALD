<?php

namespace Modules\Core\Support;

use Illuminate\Support\Facades\Gate;

/**
 * Registre de navigation : chaque module y déclare ses écrans, rangés par groupe
 * dans la barre latérale. Un élément peut exiger une autorisation (Gate).
 *
 * @phpstan-type Element array{cle: string, libelle: string, route: string, icone: string, ordre: int, mobile: bool, groupe: string, autorisation: ?string}
 */
class Navigation
{
    /**
     * Groupes de la barre latérale, dans l'ordre d'affichage.
     *
     * @var array<string, string>
     */
    public const GROUPES = [
        'pilotage' => 'Pilotage',
        'organisation' => 'Organisation',
        'relations' => 'Relations',
        'finances' => 'Finances',
        'systeme' => 'Système',
    ];

    /** @var array<string, Element> */
    private array $elements = [];

    public function ajouter(
        string $cle,
        string $libelle,
        string $route,
        string $icone,
        int $ordre = 50,
        bool $mobile = false,
        string $groupe = 'organisation',
        ?string $autorisation = null,
    ): void {
        $this->elements[$cle] = compact('cle', 'libelle', 'route', 'icone', 'ordre', 'mobile', 'groupe', 'autorisation');
    }

    /**
     * Éléments visibles par l'utilisateur courant, triés.
     *
     * @return list<Element>
     */
    public function elements(): array
    {
        $elements = array_values(array_filter(
            $this->elements,
            fn (array $e): bool => $e['autorisation'] === null || Gate::allows($e['autorisation']),
        ));
        usort($elements, fn (array $a, array $b): int => $a['ordre'] <=> $b['ordre']);

        return $elements;
    }

    /**
     * Éléments regroupés pour la barre latérale.
     *
     * @return array<string, array{libelle: string, elements: list<Element>}>
     */
    public function groupes(): array
    {
        $groupes = [];
        foreach ($this->elements() as $element) {
            $groupes[$element['groupe']]['elements'][] = $element;
        }

        $ordonnes = [];
        foreach (array_merge(array_keys(self::GROUPES), array_keys($groupes)) as $cle) {
            if (isset($groupes[$cle]) && ! isset($ordonnes[$cle])) {
                $ordonnes[$cle] = ['libelle' => self::GROUPES[$cle] ?? ucfirst($cle), 'elements' => $groupes[$cle]['elements']];
            }
        }

        return $ordonnes;
    }

    /**
     * @return list<Element>
     */
    public function mobiles(): array
    {
        return array_values(array_filter($this->elements(), fn (array $e): bool => $e['mobile']));
    }
}
