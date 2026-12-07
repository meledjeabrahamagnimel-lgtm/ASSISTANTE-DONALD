<?php

namespace Modules\Reunions\Console;

use Illuminate\Console\Command;
use Modules\Reunions\Contracts\RedacteurRapport;
use Modules\Reunions\Enums\StatutReunion;
use Modules\Reunions\Jobs\GenererRapport;
use Modules\Reunions\Models\Reunion;

/**
 * Filet de sécurité planifié : rédige les comptes rendus restés en attente
 * (file d'attente arrêtée, moteur rebranché depuis).
 */
class FinaliserReunions extends Command
{
    protected $signature = 'donald:reunions:finaliser';

    protected $description = 'Rédige les comptes rendus de réunion restés en attente';

    public function handle(RedacteurRapport $redacteur): int
    {
        $reunions = Reunion::query()
            ->where(fn ($q) => $q
                ->where(fn ($r) => $r->where('statut', StatutReunion::Redaction)->where('fin_at', '<=', now()->subMinutes(10)))
                ->when($redacteur->estDisponible(), fn ($r) => $r->orWhere('statut', StatutReunion::EnAttenteMoteur)))
            ->orderBy('fin_at')
            ->limit(3)
            ->get();

        foreach ($reunions as $reunion) {
            $reunion->update(['statut' => StatutReunion::Redaction]);
            GenererRapport::dispatchSync($reunion->id);
            $this->info("{$reunion->titre} : {$reunion->fresh()?->statut->libelle()}");
        }

        return self::SUCCESS;
    }
}
