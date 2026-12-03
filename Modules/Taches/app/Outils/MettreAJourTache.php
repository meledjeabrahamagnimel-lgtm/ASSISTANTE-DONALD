<?php

namespace Modules\Taches\Outils;

use Illuminate\Support\Carbon;
use Modules\Core\Contracts\OutilDonalde;
use Modules\Core\Models\AuditLog;
use Modules\Taches\Enums\Priorite;
use Modules\Taches\Enums\StatutTache;
use Modules\Taches\Models\Tache;

class MettreAJourTache implements OutilDonalde
{
    public function nom(): string
    {
        return 'mettre_a_jour_tache';
    }

    public function description(): string
    {
        return 'Met à jour une tâche existante (identifiant obtenu via lister_taches) : statut (fait, en cours…), report à une nouvelle échéance, priorité. Utilise-le quand je réponds à une relance « sur quoi travailles-tu ? ».';
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'id' => ['type' => 'integer'],
                'statut' => ['type' => 'string', 'enum' => array_column(StatutTache::cases(), 'value')],
                'reporter_a' => ['type' => 'string', 'description' => 'Nouvelle échéance ISO 8601'],
                'priorite' => ['type' => 'integer', 'enum' => [1, 2, 3, 4]],
            ],
            'required' => ['id'],
        ];
    }

    public function executer(array $parametres): array
    {
        $tache = Tache::query()->find($parametres['id']);
        if (! $tache) {
            return ['ok' => false, 'erreur' => 'Tâche introuvable.'];
        }

        if (isset($parametres['reporter_a'])) {
            $tache->reporter(Carbon::parse($parametres['reporter_a']));
        }
        if (isset($parametres['statut'])) {
            $statut = StatutTache::from($parametres['statut']);
            $statut === StatutTache::Faite ? $tache->marquerFaite() : $tache->update(['statut' => $statut]);
        }
        if (isset($parametres['priorite'])) {
            $tache->update(['priorite' => Priorite::from((int) $parametres['priorite'])]);
        }

        AuditLog::noter('tache.modifiee', $tache, $parametres, 'donalde');

        return ['ok' => true, 'resume' => "« {$tache->titre} » : {$tache->statut->libelle()}".($tache->echeance_at ? ', échéance '.$tache->echeance_at->translatedFormat('j F H\hi') : '').'.'];
    }
}
