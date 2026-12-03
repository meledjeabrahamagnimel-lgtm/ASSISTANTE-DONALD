<?php

namespace Modules\Agenda\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Modules\Agenda\Contracts\SynchroCalendrier;
use Modules\Agenda\Models\Evenement;

class SynchroniserEvenement implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public Evenement $evenement) {}

    public function handle(SynchroCalendrier $synchro): void
    {
        if (! $synchro->estConfiguree()) {
            return;
        }

        $identifiant = $synchro->pousser($this->evenement);

        $this->evenement->updateQuietly(['google_event_id' => $identifiant, 'synchronise_at' => now()]);
    }
}
