<?php

namespace Modules\Core\Support;

/**
 * Registre de navigation : chaque module y déclare ses écrans.
 */
class Navigation
{
    /** @var array<string, array{cle: string, libelle: string, route: string, icone: string, ordre: int, mobile: bool}> */
    private array $elements = [];

    public function ajouter(string $cle, string $libelle, string $route, string $icone, int $ordre = 50, bool $mobile = false): void
    {
        $this->elements[$cle] = compact('cle', 'libelle', 'route', 'icone', 'ordre', 'mobile');
    }

    /**
     * @return list<array{cle: string, libelle: string, route: string, icone: string, ordre: int, mobile: bool}>
     */
    public function elements(): array
    {
        $elements = array_values($this->elements);
        usort($elements, fn (array $a, array $b): int => $a['ordre'] <=> $b['ordre']);

        return $elements;
    }

    /**
     * @return list<array{cle: string, libelle: string, route: string, icone: string, ordre: int, mobile: bool}>
     */
    public function mobiles(): array
    {
        return array_values(array_filter($this->elements(), fn (array $e): bool => $e['mobile']));
    }
}
