<?php

namespace Modules\Assistant\Services;

use Modules\Assistant\Contracts\SyntheseVocale;
use RuntimeException;

/**
 * Aucun service serveur : l'application utilise la voix française du navigateur.
 */
class SyntheseNavigateur implements SyntheseVocale
{
    public function estConfiguree(): bool
    {
        return false;
    }

    public function synthetiser(string $texte): string
    {
        throw new RuntimeException('Synthèse vocale serveur non configurée.');
    }
}
