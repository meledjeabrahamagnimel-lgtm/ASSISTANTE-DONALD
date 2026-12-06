<?php

namespace Modules\Taches\Outils;

use Modules\Core\Contracts\OutilDonalde;
use Modules\Core\Models\AuditLog;
use Modules\Taches\Models\Tache;

class SupprimerTache implements OutilDonalde
{
    public function nom(): string
    {
        return 'supprimer_tache';
    }

    public function description(): string
    {
        return "Supprime définitivement une tâche (identifiant obtenu via lister_taches) quand l'utilisateur le demande. Pour une tâche simplement terminée ou abandonnée, préfère mettre_a_jour_tache.";
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => ['id' => ['type' => 'integer']],
            'required' => ['id'],
        ];
    }

    public function executer(array $parametres): array
    {
        $tache = Tache::query()->find($parametres['id']);
        if (! $tache) {
            return ['ok' => false, 'erreur' => 'Tâche introuvable.'];
        }

        AuditLog::noter('tache.supprimee', $tache, ['titre' => $tache->titre], 'donalde');
        $tache->delete();

        return ['ok' => true, 'resume' => "Tâche « {$tache->titre} » supprimée."];
    }
}
