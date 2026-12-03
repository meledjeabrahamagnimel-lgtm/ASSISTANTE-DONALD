<?php

namespace Modules\Tiers\Enums;

enum TypeTiers: string
{
    case Client = 'client';
    case Fournisseur = 'fournisseur';
    case Prospect = 'prospect';
    case Partenaire = 'partenaire';

    public function libelle(): string
    {
        return match ($this) {
            self::Client => 'Client',
            self::Fournisseur => 'Fournisseur',
            self::Prospect => 'Prospect',
            self::Partenaire => 'Partenaire',
        };
    }

    public function pluriel(): string
    {
        return $this->libelle().'s';
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $t): array => [$t->value => $t->libelle()])->all();
    }
}
