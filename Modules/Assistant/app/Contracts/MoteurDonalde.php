<?php

namespace Modules\Assistant\Contracts;

use Modules\Assistant\Models\Conversation;
use Modules\Assistant\Support\Reponse;

/**
 * Le moteur qui comprend, agit via les outils des modules et répond.
 */
interface MoteurDonalde
{
    public function estConfigure(): bool;

    /**
     * @param  string|null  $consigne  Instruction ponctuelle (rituel du matin, relance…)
     */
    public function repondre(Conversation $conversation, string $message, ?string $consigne = null): Reponse;
}
