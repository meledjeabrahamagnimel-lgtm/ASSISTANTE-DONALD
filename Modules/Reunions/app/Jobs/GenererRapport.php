<?php

namespace Modules\Reunions\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Modules\Reunions\Contracts\RedacteurRapport;
use Modules\Reunions\Enums\StatutReunion;
use Modules\Reunions\Models\Reunion;
use Modules\Reunions\Services\RapportReunion;

/**
 * Rédige le compte rendu en tâche de fond (une réunion de plusieurs heures
 * dépasserait le délai d'une requête web). Attend d'abord la transcription
 * des derniers morceaux audio.
 */
class GenererRapport implements ShouldQueue
{
    use Queueable;

    /** Laisse le temps aux derniers morceaux audio d'être transcrits (attentes de 20 s). */
    public int $tries = 40;

    public int $timeout = 1800;

    public function __construct(public int $reunionId) {}

    public function handle(RapportReunion $rapport, RedacteurRapport $redacteur): void
    {
        $reunion = Reunion::query()->find($this->reunionId);

        if ($reunion === null || ! in_array($reunion->statut, [StatutReunion::Redaction, StatutReunion::EnAttenteMoteur], true)) {
            return;
        }

        if ($this->attempts() < $this->tries && Storage::disk('local')->files($reunion->dossierAudio()) !== []) {
            $this->release(20);

            return;
        }

        if (! $redacteur->estDisponible()) {
            $reunion->update(['statut' => StatutReunion::EnAttenteMoteur]);

            return;
        }

        // Un seul rédacteur à la fois par réunion (file d'attente et filet de sécurité planifié).
        $verrou = Cache::lock('reunion-rapport-'.$reunion->id, $this->timeout);
        if (! $verrou->get()) {
            return;
        }

        try {
            $contenu = $rapport->rediger($reunion);

            $reunion->update($contenu === null
                ? ['statut' => StatutReunion::EnAttenteMoteur]
                : ['statut' => StatutReunion::Terminee, 'rapport' => $contenu, 'rapport_at' => now()]);
        } finally {
            $verrou->release();
        }
    }
}
