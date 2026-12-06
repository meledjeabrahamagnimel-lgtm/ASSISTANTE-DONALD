<?php

namespace Modules\Agenda\Outils;

use Modules\Agenda\Models\Evenement;
use Modules\Core\Contracts\OutilDonalde;
use Modules\Core\Models\AuditLog;

class SupprimerEvenement implements OutilDonalde
{
    public function nom(): string
    {
        return 'supprimer_evenement';
    }

    public function description(): string
    {
        return "Supprime (annule) un rendez-vous de l'agenda (identifiant obtenu via lister_agenda) quand l'utilisateur le demande.";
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
        $evenement = Evenement::query()->find($parametres['id']);
        if (! $evenement) {
            return ['ok' => false, 'erreur' => 'Rendez-vous introuvable.'];
        }

        AuditLog::noter('evenement.supprime', $evenement, ['titre' => $evenement->titre], 'donalde');
        $evenement->delete();

        return ['ok' => true, 'resume' => "Rendez-vous « {$evenement->titre} » supprimé."];
    }
}
