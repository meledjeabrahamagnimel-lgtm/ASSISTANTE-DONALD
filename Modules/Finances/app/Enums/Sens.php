<?php

namespace Modules\Finances\Enums;

enum Sens: string
{
    case Encaissement = 'encaissement';
    case Decaissement = 'decaissement';

    public function libelle(): string
    {
        return $this === self::Encaissement ? 'Encaissement' : 'Décaissement';
    }

    public function signe(): int
    {
        return $this === self::Encaissement ? 1 : -1;
    }
}
