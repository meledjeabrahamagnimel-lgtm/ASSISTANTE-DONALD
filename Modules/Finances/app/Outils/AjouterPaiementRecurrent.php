<?php

namespace Modules\Finances\Outils;

use Illuminate\Support\Carbon;
use Modules\Core\Contracts\OutilDonalde;
use Modules\Core\Enums\Pole;
use Modules\Core\Models\AuditLog;
use Modules\Core\Support\Fcfa;
use Modules\Finances\Models\PaiementRecurrent;

class AjouterPaiementRecurrent implements OutilDonalde
{
    public function nom(): string
    {
        return 'ajouter_paiement_recurrent';
    }

    public function description(): string
    {
        return 'Ajoute une échéance récurrente (loyer, scolarité, facture, engagement financier mensuel) avec rappel quelques jours avant.';
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'libelle' => ['type' => 'string'],
                'pole' => ['type' => 'string', 'enum' => array_column(Pole::cases(), 'value')],
                'montant' => ['type' => 'integer', 'description' => 'FCFA'],
                'frequence' => ['type' => 'string', 'enum' => ['mensuelle', 'trimestrielle', 'annuelle']],
                'prochaine_echeance' => ['type' => 'string', 'description' => 'AAAA-MM-JJ'],
                'rappel_jours_avant' => ['type' => 'integer'],
            ],
            'required' => ['libelle', 'pole', 'montant', 'prochaine_echeance'],
        ];
    }

    public function executer(array $parametres): array
    {
        $paiement = PaiementRecurrent::query()->create([
            'libelle' => $parametres['libelle'],
            'pole' => Pole::from($parametres['pole']),
            'montant' => (int) $parametres['montant'],
            'frequence' => $parametres['frequence'] ?? 'mensuelle',
            'prochaine_echeance' => Carbon::parse($parametres['prochaine_echeance'])->toDateString(),
            'rappel_jours_avant' => (int) ($parametres['rappel_jours_avant'] ?? 3),
        ]);
        AuditLog::noter('paiement.cree', $paiement, $parametres, 'donalde');

        return ['ok' => true, 'resume' => sprintf('« %s » (%s, %s) ajouté ; rappel %d jours avant le %s.', $paiement->libelle, Fcfa::format($paiement->montant), $paiement->frequence, $paiement->rappel_jours_avant, $paiement->prochaine_echeance->translatedFormat('j F'))];
    }
}
