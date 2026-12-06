<?php

namespace Modules\Courriels\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Modules\Courriels\Contracts\Resumeur;
use Modules\Courriels\Models\Courriel;

/**
 * Fait résumer un courriel par Donald. Sans moteur, le résumé reste vide.
 */
class ResumerCourriel implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public function __construct(public int $courrielId) {}

    public function handle(Resumeur $resumeur): void
    {
        $courriel = Courriel::query()->find($this->courrielId);

        if ($courriel === null || filled($courriel->resume) || ! $resumeur->estDisponible()) {
            return;
        }

        $resume = $resumeur->resumer($courriel->expediteur(), (string) $courriel->sujet, (string) $courriel->corps);

        if ($resume !== null) {
            $courriel->forceFill(['resume' => $resume])->save();
        }
    }
}
