<?php

namespace Modules\Tiers\Outils;

use Modules\Core\Contracts\OutilDonalde;
use Modules\Core\Models\AuditLog;
use Modules\Tiers\Models\Mission;

class SupprimerMission implements OutilDonalde
{
    public function nom(): string
    {
        return 'supprimer_mission';
    }

    public function description(): string
    {
        return "Supprime définitivement une mission (identifiant obtenu via rechercher_tiers ou echeances_missions) quand l'utilisateur le demande. Pour une mission achevée, préfère enregistrer_mission avec le statut « terminee ».";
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
        $mission = Mission::query()->with('tiers')->find($parametres['id']);
        if (! $mission) {
            return ['ok' => false, 'erreur' => 'Mission introuvable.'];
        }

        AuditLog::noter('mission.supprimee', $mission, ['mission' => $mission->titre()], 'donalde');
        $mission->delete();

        return ['ok' => true, 'resume' => "Mission « {$mission->titre()} » supprimée."];
    }
}
