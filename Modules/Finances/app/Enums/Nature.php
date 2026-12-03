<?php

namespace Modules\Finances\Enums;

enum Nature: string
{
    case Operation = 'operation';
    case FinancementInterne = 'financement_interne';
    case FinancementExterne = 'financement_externe';

    public function libelle(): string
    {
        return match ($this) {
            self::Operation => 'Opération',
            self::FinancementInterne => 'Financement interne',
            self::FinancementExterne => 'Financement externe',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $n) => [$n->value => $n->libelle()])->all();
    }
}
