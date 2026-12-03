<?php

namespace Modules\Taches\Outils;

use Illuminate\Support\Carbon;
use Modules\Core\Contracts\OutilDonalde;
use Modules\Core\Enums\Pole;
use Modules\Core\Models\AuditLog;
use Modules\Taches\Enums\Priorite;
use Modules\Taches\Models\Tache;

class CreerTache implements OutilDonalde
{
    public function nom(): string
    {
        return 'creer_tache';
    }

    public function description(): string
    {
        return "Crée une tâche (chose à faire, démarche, relance) dans le bon pôle. Pour un rendez-vous à heure fixe, préfère creer_evenement. Classe le pôle d'après le contexte : cabinet (clients, DGI, CNPS, collaborateurs), famille, eglise, etudes, social, spirituel, couple, sante, finances.";
    }

    public function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'titre' => ['type' => 'string', 'description' => 'Intitulé court et actionnable'],
                'pole' => ['type' => 'string', 'enum' => array_column(Pole::cases(), 'value')],
                'priorite' => ['type' => 'integer', 'enum' => [1, 2, 3, 4], 'description' => '1 urgente, 2 haute, 3 normale, 4 basse'],
                'echeance' => ['type' => 'string', 'description' => 'Date et heure ISO 8601 (fuseau Africa/Abidjan), facultatif'],
                'interlocuteur' => ['type' => 'string', 'description' => 'Personne concernée, facultatif'],
                'description' => ['type' => 'string'],
            ],
            'required' => ['titre', 'pole'],
        ];
    }

    public function executer(array $parametres): array
    {
        $tache = Tache::query()->create([
            'titre' => $parametres['titre'],
            'pole' => Pole::from($parametres['pole']),
            'priorite' => Priorite::tryFrom((int) ($parametres['priorite'] ?? 3)) ?? Priorite::Normale,
            'echeance_at' => isset($parametres['echeance']) ? Carbon::parse($parametres['echeance']) : null,
            'interlocuteur' => $parametres['interlocuteur'] ?? null,
            'description' => $parametres['description'] ?? null,
            'source' => 'donalde',
        ]);

        AuditLog::noter('tache.creee', $tache, ['titre' => $tache->titre], 'donalde');

        return [
            'ok' => true,
            'id' => $tache->id,
            'resume' => sprintf('Tâche « %s » créée (%s%s).', $tache->titre, $tache->pole->court(), $tache->echeance_at ? ', '.$tache->echeance_at->translatedFormat('l j F H\hi') : ''),
            'lien' => route('taches.edit', $tache),
        ];
    }
}
