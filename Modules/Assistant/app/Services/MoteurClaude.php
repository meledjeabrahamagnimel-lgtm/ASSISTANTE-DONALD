<?php

namespace Modules\Assistant\Services;

use Anthropic\Client;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\Exceptions\RateLimitException;
use Illuminate\Support\Facades\Log;
use Modules\Assistant\Contracts\MoteurDonalde;
use Modules\Assistant\Models\Conversation;
use Modules\Assistant\Models\Message;
use Modules\Assistant\Support\Phrases;
use Modules\Assistant\Support\Reponse;
use Modules\Core\Models\Mesure;

/**
 * Moteur Claude (API Messages + outils), boucle d'outils gérée ici : Claude
 * choisit l'outil, Laravel l'exécute et lui renvoie le résultat.
 */
class MoteurClaude implements MoteurDonalde
{
    /** Garde-fou : nombre maximal d'allers-retours d'outils par message. */
    private const TOURS_MAX = 8;

    /**
     * @param  array{cle_api: ?string, modele: string, effort: string, max_tokens: int, historique: int}  $config
     */
    public function __construct(
        private array $config,
        private ExecuteurOutils $executeur,
        private Consignes $consignes,
    ) {}

    public function estConfigure(): bool
    {
        return filled($this->config['cle_api']);
    }

    public function repondre(Conversation $conversation, string $message, ?string $consigne = null): Reponse
    {
        $client = new Client(apiKey: $this->config['cle_api']);
        $messages = $this->historique($conversation);
        $messages[] = ['role' => 'user', 'content' => $consigne ? "[Consigne : {$consigne}]\n\n{$message}" : $message];

        $outils = $this->executeur->definitions();
        $systeme = [
            ['type' => 'text', 'text' => $this->consignes->systeme(), 'cacheControl' => ['type' => 'ephemeral']],
            ['type' => 'text', 'text' => $this->consignes->contexte()],
        ];

        $actions = [];
        $entree = 0;
        $sortie = 0;

        try {
            for ($tour = 0; $tour < self::TOURS_MAX; $tour++) {
                $debut = microtime(true);
                $reponse = $client->beta->messages->create(
                    maxTokens: $this->config['max_tokens'],
                    messages: $messages,
                    model: $this->config['modele'],
                    system: $systeme,
                    tools: $outils,
                    outputConfig: ['effort' => $this->config['effort']],
                    betas: ['server-side-fallback-2026-07-01'],
                    fallbacks: 'default',
                );

                Mesure::noter('moteur', 'Réponse de Claude', $debut);
                $entree += $reponse->usage->inputTokens ?? 0;
                $sortie += $reponse->usage->outputTokens ?? 0;

                if ($reponse->stopReason === 'refusal') {
                    return new Reponse(Phrases::REFUS, $actions, $entree, $sortie);
                }

                if ($reponse->stopReason !== 'tool_use') {
                    return new Reponse($this->texte($reponse->content) ?: Phrases::NOTE, $actions, $entree, $sortie);
                }

                $resultats = [];
                foreach ($reponse->content as $bloc) {
                    if ($bloc->type !== 'tool_use') {
                        continue;
                    }
                    $execution = $this->executeur->executer($bloc->name, (array) $bloc->input);
                    $actions[] = ExecuteurOutils::trace($bloc->name, $execution);
                    $resultats[] = [
                        'type' => 'tool_result',
                        'toolUseID' => $bloc->id,
                        'content' => json_encode($execution['resultat'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        'isError' => $execution['erreur'],
                    ];
                }

                $messages[] = ['role' => 'assistant', 'content' => $reponse->content];
                $messages[] = ['role' => 'user', 'content' => $resultats];
            }
        } catch (RateLimitException) {
            Mesure::noter('moteur', 'Réponse de Claude (saturé)', $debut ?? microtime(true), false);

            return new Reponse(Phrases::SATUREE, $actions);
        } catch (APIStatusException|APIConnectionException $exception) {
            Mesure::noter('moteur', 'Réponse de Claude (erreur)', $debut ?? microtime(true), false);
            Log::error('Donald : erreur de l\'API Claude', ['message' => $exception->getMessage()]);

            return new Reponse(Phrases::MOTEUR_INJOIGNABLE, $actions);
        }

        return new Reponse(Phrases::ACTIONS_MULTIPLES, $actions, $entree, $sortie);
    }

    /**
     * Historique texte des derniers échanges (les blocs d'outils ne sont pas rejoués).
     *
     * @return list<array{role: string, content: string}>
     */
    private function historique(Conversation $conversation): array
    {
        $messages = $conversation->messages()->reorder()->latest('id')->limit($this->config['historique'])->get()->reverse()->values();

        $historique = [];
        foreach ($messages as $message) {
            /** @var Message $message */
            $texte = $message->contenu;
            if ($message->role === 'assistant' && $message->actions) {
                $texte .= "\n[Actions effectuées : ".collect($message->actions)->pluck('resume')->filter()->join(' | ').']';
            }
            $historique[] = ['role' => $message->role, 'content' => $texte];
        }

        // L'API exige que la conversation commence par un message utilisateur.
        while ($historique !== [] && $historique[0]['role'] !== 'user') {
            array_shift($historique);
        }

        return $historique;
    }

    /**
     * @param  array<int, object>  $contenu
     */
    private function texte(array $contenu): string
    {
        $morceaux = [];
        foreach ($contenu as $bloc) {
            if ($bloc->type === 'text') {
                $morceaux[] = $bloc->text;
            }
        }

        return trim(implode("\n\n", $morceaux));
    }
}
