<?php

namespace Modules\Core\Console;

use Illuminate\Console\Command;
use Modules\Core\Models\AuditLog;

/**
 * Vérifie l'intégrité du chaînage du journal d'audit.
 */
class VerifierJournal extends Command
{
    protected $signature = 'donalde:audit:verifier';

    protected $description = 'Vérifie que le journal d’audit n’a pas été altéré';

    public function handle(): int
    {
        $rupture = AuditLog::premiereRupture();

        if ($rupture !== null) {
            $this->error("Journal altéré : chaîne rompue à l’entrée n° {$rupture}.");

            return self::FAILURE;
        }

        $this->info('Journal intègre ('.AuditLog::query()->count().' entrées).');

        return self::SUCCESS;
    }
}
