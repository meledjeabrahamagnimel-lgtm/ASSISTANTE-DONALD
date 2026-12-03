<?php

namespace Modules\Agenda\Contracts;

use Modules\Agenda\Models\Evenement;

/**
 * Synchronisation avec un calendrier externe (Google Calendar, un calendrier par pôle).
 */
interface SynchroCalendrier
{
    public function estConfiguree(): bool;

    /**
     * Crée ou met à jour l'événement côté calendrier externe et renvoie son identifiant.
     */
    public function pousser(Evenement $evenement): ?string;

    public function supprimer(Evenement $evenement): void;
}
