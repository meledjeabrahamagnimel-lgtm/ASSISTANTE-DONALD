<?php

namespace Modules\Finances\Outils;

use Modules\Core\Contracts\OutilDonalde;
use Modules\Finances\Models\PaiementRecurrent;
use Modules\Finances\Services\Tresorerie;

class SoldesTresorerie implements OutilDonalde
{
    public function __construct(private Tresorerie $tresorerie) {}

    public function nom(): string
    {
        return 'soldes_tresorerie';
    }

    public function description(): string
    {
        return 'Donne les soldes actuels des quatre comptes (FCFA), les totaux cabinet et perso, et les paiements récurrents des 15 prochains jours.';
    }

    public function schema(): array
    {
        return ['type' => 'object', 'properties' => new \stdClass];
    }

    public function executer(array $parametres): array
    {
        $soldes = $this->tresorerie->soldes(now()->startOfMonth(), now()->endOfDay());

        return [
            'comptes' => $soldes['comptes']->map(fn (array $l) => ['compte' => $l['compte']->libelle, 'solde' => $l['cloture']])->values()->all(),
            'totaux' => collect($soldes['totaux'])->map(fn (array $t) => $t['cloture'])->all(),
            'echeances' => PaiementRecurrent::query()->where('actif', true)->where('prochaine_echeance', '<=', now()->addDays(15))->orderBy('prochaine_echeance')->get()
                ->map(fn (PaiementRecurrent $p) => ['libelle' => $p->libelle, 'montant' => $p->montant, 'date' => $p->prochaine_echeance->toDateString()])->all(),
        ];
    }
}
