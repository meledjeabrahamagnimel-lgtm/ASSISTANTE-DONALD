<?php

namespace Modules\Tiers\Enums;

enum StatutMission: string
{
    case Proposee = 'proposee';
    case EnCours = 'en_cours';
    case Suspendue = 'suspendue';
    case Terminee = 'terminee';

    public function libelle(): string
    {
        return match ($this) {
            self::Proposee => 'Proposée',
            self::EnCours => 'En cours',
            self::Suspendue => 'Suspendue',
            self::Terminee => 'Terminée',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $s): array => [$s->value => $s->libelle()])->all();
    }
}
