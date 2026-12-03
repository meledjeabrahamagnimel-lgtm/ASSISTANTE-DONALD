<?php

namespace Modules\Integrations\Outils;

use Modules\Core\Contracts\OutilDonalde;
use Modules\Integrations\Contracts\TaskFlow;

class ConsulterTaskFlow implements OutilDonalde
{
    public function __construct(private TaskFlow $taskFlow) {}

    public function nom(): string
    {
        return 'consulter_taskflow';
    }

    public function description(): string
    {
        return 'Liste les tâches ouvertes du cabinet dans TaskFlow (lecture seule) : dossiers clients, échéances. À utiliser pour le pôle Cabinet.';
    }

    public function schema(): array
    {
        return ['type' => 'object', 'properties' => new \stdClass];
    }

    public function executer(array $arguments): array
    {
        if (! $this->taskFlow->estConfigure()) {
            return ['ok' => false, 'resume' => "TaskFlow n'est pas encore connecté : l'administrateur doit renseigner son adresse et son jeton."];
        }

        $taches = $this->taskFlow->tachesOuvertes();

        return ['ok' => true, 'resume' => count($taches).' tâche(s) ouverte(s) dans TaskFlow', 'taches' => $taches];
    }
}
