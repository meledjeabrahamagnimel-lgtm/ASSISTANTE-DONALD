<?php

namespace Modules\Agenda\Services;

use Modules\Agenda\Contracts\SynchroCalendrier;
use Modules\Agenda\Models\Evenement;

/**
 * Pilote utilisé tant que Google Calendar n'est pas relié : l'agenda reste local.
 */
class SynchroNulle implements SynchroCalendrier
{
    public function estConfiguree(): bool
    {
        return false;
    }

    public function pousser(Evenement $evenement): ?string
    {
        return null;
    }

    public function supprimer(Evenement $evenement): void {}
}
