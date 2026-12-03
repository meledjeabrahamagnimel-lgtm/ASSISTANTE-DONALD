<?php

namespace Modules\Taches\Enums;

enum Priorite: int
{
    case Urgente = 1;
    case Haute = 2;
    case Normale = 3;
    case Basse = 4;

    public function libelle(): string
    {
        return match ($this) {
            self::Urgente => 'Urgente',
            self::Haute => 'Haute',
            self::Normale => 'Normale',
            self::Basse => 'Basse',
        };
    }

    public function feu(): string
    {
        return match ($this) {
            self::Urgente => 'feu-rouge',
            self::Haute => 'feu-orange',
            self::Normale => 'feu-vert',
            self::Basse => 'bg-trait',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $p) => [$p->value => $p->libelle()])->all();
    }
}
