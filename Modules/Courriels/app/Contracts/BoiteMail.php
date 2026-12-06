<?php

namespace Modules\Courriels\Contracts;

use Illuminate\Support\Carbon;

/**
 * Accès en lecture seule à la boîte mail du propriétaire.
 */
interface BoiteMail
{
    public function estConfiguree(): bool;

    public function dossier(): string;

    /**
     * Messages bruts (RFC 822) plus récents que $dernierUid, ou reçus depuis
     * $depuis lors du premier passage. Les messages ne sont pas marqués lus.
     *
     * @return list<array{uid: int, brut: string}>
     */
    public function relever(?int $dernierUid, Carbon $depuis, int $maximum): array;
}
