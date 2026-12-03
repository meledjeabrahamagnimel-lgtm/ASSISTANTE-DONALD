<?php

namespace Modules\PlanDeMatch\Outils;

use Modules\Core\Contracts\OutilDonalde;
use Modules\Core\Models\AuditLog;
use Modules\PlanDeMatch\Models\Routine;

class PointerRoutine implements OutilDonalde
{
    public function nom(): string
    {
        return 'pointer_routine';
    }

    public function description(): string
    {
        return "Pointe une habitude comme faite (ou non) aujourd'hui et renvoie la chaîne de jours consécutifs. Sans identifiant, renvoie la liste des routines du jour. Au bilan du soir, demande si c'était une action réelle ou seulement de la préparation.";
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'id' => ['type' => 'integer'],
                'fait' => ['type' => 'boolean'],
                'action_reelle' => ['type' => 'boolean', 'description' => 'Vrai si action réelle, faux si seulement préparation'],
            ],
        ];
    }

    public function executer(array $parametres): array
    {
        if (! isset($parametres['id'])) {
            return ['routines' => Routine::query()->get()->filter->estPrevueLe(today())->map(fn (Routine $r) => [
                'id' => $r->id, 'intitule' => $r->intitule, 'creneau' => $r->creneau(), 'faite' => $r->estFaiteLe(today()), 'chaine' => $r->chaine(),
            ])->values()->all()];
        }

        $routine = Routine::query()->find($parametres['id']);
        if (! $routine) {
            return ['ok' => false, 'erreur' => 'Routine introuvable.'];
        }

        $routine->pointer(today(), (bool) ($parametres['fait'] ?? true), $parametres['action_reelle'] ?? null);
        AuditLog::noter('routine.pointee', $routine, $parametres, 'donalde');

        return ['ok' => true, 'resume' => "« {$routine->intitule} » : chaîne de {$routine->chaine()} jour(s).", 'etat' => $routine->etat];
    }
}
