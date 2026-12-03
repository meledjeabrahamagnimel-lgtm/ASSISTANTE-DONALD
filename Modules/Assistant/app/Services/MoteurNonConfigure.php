<?php

namespace Modules\Assistant\Services;

use Modules\Assistant\Contracts\MoteurDonalde;
use Modules\Assistant\Models\Conversation;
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
        return new Reponse("Mon moteur n'est pas encore branché : renseignez ANTHROPIC_API_KEY dans le fichier .env du serveur. En attendant, vous pouvez saisir vos tâches et rendez-vous dans les écrans Tâches et Agenda.");
    }
}
