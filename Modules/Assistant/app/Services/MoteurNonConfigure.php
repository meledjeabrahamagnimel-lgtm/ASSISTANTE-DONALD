<?php

namespace Modules\Assistant\Services;

use Modules\Assistant\Contracts\MoteurDonalde;
use Modules\Assistant\Models\Conversation;
use Modules\Assistant\Support\Phrases;
use Modules\Assistant\Support\Reponse;

/**
 * Utilisé tant que la clé API Anthropic n'est pas renseignée.
 */
class MoteurNonConfigure implements MoteurDonalde
{
    public function estConfigure(): bool
    {
        return false;
    }

    public function repondre(Conversation $conversation, string $message, ?string $consigne = null): Reponse
    {
        return new Reponse(Phrases::MOTEUR_NON_BRANCHE);
    }
}
