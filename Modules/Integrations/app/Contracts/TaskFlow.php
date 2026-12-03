<?php

namespace Modules\Integrations\Contracts;

/**
 * Connecteur TaskFlow (gestion des dossiers du cabinet), en lecture seule.
 */
interface TaskFlow
{
    public function estConfigure(): bool;

    /**
     * @return list<array{titre: string, echeance: ?string, statut: ?string, client: ?string}>
     */
    public function tachesOuvertes(): array;
}
