<?php

namespace Modules\Tiers\Enums;

/**
 * Métiers du cabinet suivis pour un client.
 */
enum TypeMission: string
{
    case Comptabilite = 'comptabilite';
    case Fiscalite = 'fiscalite';
    case Audit = 'audit';
    case CommissariatAuxComptes = 'cac';
    case Social = 'social';
    case Juridique = 'juridique';
    case Conseil = 'conseil';
    case Formation = 'formation';
    case Autre = 'autre';

    public function libelle(): string
    {
        return match ($this) {
            self::Comptabilite => 'Comptabilité',
            self::Fiscalite => 'Fiscalité',
            self::Audit => 'Audit',
            self::CommissariatAuxComptes => 'Commissariat aux comptes',
            self::Social => 'Social et paie',
            self::Juridique => 'Juridique',
            self::Conseil => 'Conseil',
            self::Formation => 'Formation',
            self::Autre => 'Autre',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $t): array => [$t->value => $t->libelle()])->all();
    }
}
