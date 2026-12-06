<?php

namespace Modules\Courriels\Services;

use Illuminate\Support\Str;
use Modules\Courriels\Contracts\BoiteMail;
use Modules\Courriels\Jobs\ResumerCourriel;
use Modules\Courriels\Models\Courriel;
use Modules\Courriels\Support\MessageMime;

/**
 * Relève les nouveaux messages de la boîte mail, les range, puis les fait résumer.
 */
class Releve
{
    public function __construct(private BoiteMail $boite) {}

    /**
     * @return int Nombre de nouveaux courriels rangés
     */
    public function executer(): int
    {
        $dossier = $this->boite->dossier();
        $dernierUid = Courriel::query()->where('dossier', $dossier)->max('uid');

        $messages = $this->boite->relever(
            $dernierUid !== null ? (int) $dernierUid : null,
            today()->subDays((int) config('courriels.releve.premiers_jours', 7)),
            (int) config('courriels.releve.maximum', 100),
        );

        $nouveaux = 0;
        foreach ($messages as $message) {
            if (Courriel::query()->where('dossier', $dossier)->where('uid', $message['uid'])->exists()) {
                continue;
            }

            $donnees = MessageMime::analyser($message['brut']);

            if ($donnees['message_id'] !== null && Courriel::query()->where('message_id', $donnees['message_id'])->exists()) {
                continue;
            }

            Courriel::query()->create([
                ...$donnees,
                'dossier' => $dossier,
                'uid' => $message['uid'],
                'recu_le' => $donnees['recu_le'] ?? now(),
                'extrait' => Str::limit((string) preg_replace('/\s+/', ' ', $donnees['corps']), 290),
            ]);

            $nouveaux++;
        }

        return $nouveaux;
    }

    /**
     * Résume les courriels récents qui n'ont pas encore de résumé.
     *
     * @return int Nombre de courriels traités
     */
    public function resumerEnAttente(int $limite = 20): int
    {
        $ids = Courriel::query()->whereNull('resume')->recusDepuis(30)->latest('recu_le')->limit($limite)->pluck('id');

        foreach ($ids as $id) {
            ResumerCourriel::dispatchSync($id);
        }

        return $ids->count();
    }
}
