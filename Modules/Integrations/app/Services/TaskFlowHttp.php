<?php

namespace Modules\Integrations\Services;

use Illuminate\Support\Facades\Http;
use Modules\Integrations\Contracts\TaskFlow;

class TaskFlowHttp implements TaskFlow
{
    public function estConfigure(): bool
    {
        return filled(config('integrations.applications.taskflow.url')) && filled(config('integrations.applications.taskflow.jeton'));
    }

    public function tachesOuvertes(): array
    {
        if (! $this->estConfigure()) {
            return [];
        }

        $donnees = Http::withToken((string) config('integrations.applications.taskflow.jeton'))
            ->acceptJson()
            ->timeout(15)
            ->get(rtrim((string) config('integrations.applications.taskflow.url'), '/').'/api/tasks', ['status' => 'open'])
            ->throw()
            ->json('data', []);

        return array_values(array_map(fn (array $tache): array => [
            'titre' => (string) ($tache['title'] ?? $tache['titre'] ?? ''),
            'echeance' => $tache['due_date'] ?? $tache['echeance'] ?? null,
            'statut' => $tache['status'] ?? null,
            'client' => $tache['client']['name'] ?? $tache['client'] ?? null,
        ], $donnees));
    }
}
