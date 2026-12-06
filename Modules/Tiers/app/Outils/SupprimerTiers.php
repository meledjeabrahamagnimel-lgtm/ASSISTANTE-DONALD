<?php

namespace Modules\Tiers\Outils;

use Modules\Core\Contracts\OutilDonalde;
use Modules\Core\Models\AuditLog;
use Modules\Tiers\Models\Tiers;

class SupprimerTiers implements OutilDonalde
{
    public function nom(): string
    {
        return 'supprimer_tiers';
    }

    public function description(): string
    {
        return "Supprime définitivement une fiche client, fournisseur, prospect ou partenaire (identifiant obtenu via rechercher_tiers), avec ses missions et interactions, quand l'utilisateur le demande. Pour un client simplement inactif, préfère enregistrer_tiers avec actif à faux.";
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
        $tiers = Tiers::query()->find($parametres['id']);
        if (! $tiers) {
            return ['ok' => false, 'erreur' => 'Tiers introuvable.'];
        }

        AuditLog::noter('tiers.supprime', $tiers, ['nom' => $tiers->nomAffiche()], 'donalde');
        $tiers->delete();

        return ['ok' => true, 'resume' => "« {$tiers->nomAffiche()} » supprimé."];
    }
}
