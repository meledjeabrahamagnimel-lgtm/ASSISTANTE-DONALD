<?php

namespace Modules\Integrations\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Modules\Assistant\Contracts\Transcription;
use Modules\Assistant\Models\Conversation;
use Modules\Assistant\Services\Donalde;
use Modules\Integrations\Services\WhatsApp;

/**
 * Traite un message reçu du propriétaire sur WhatsApp, en file d'attente
 * pour répondre vite au webhook de Meta.
 *
 * @phpstan-type MessageEntrant array{from: string, type: string, text?: array{body: string}, audio?: array{id: string}}
 */
class TraiterMessageWhatsApp implements ShouldQueue
{
    use Queueable;

    /**
     * @param  MessageEntrant  $message
     */
    public function __construct(public array $message) {}

    public function handle(Donalde $donalde, WhatsApp $whatsApp, Transcription $transcription): void
    {
        $numero = $this->message['from'];
        $texte = match ($this->message['type']) {
            'text' => $this->message['text']['body'] ?? '',
            'audio' => $transcription->estConfiguree()
                ? $transcription->transcrire($whatsApp->telechargerMedia($this->message['audio']['id'] ?? ''))
                : '',
            default => '',
        };

        if (trim($texte) === '') {
            $whatsApp->envoyerTexte($numero, "Je n'ai pas pu lire ce message. Écrivez-moi ou envoyez une note vocale.");

            return;
        }

        $conversation = Conversation::query()
            ->where('canal', 'whatsapp')
            ->where('updated_at', '>=', now()->subHours(6))
            ->latest('updated_at')
            ->first();

        $reponse = $donalde->demander($texte, $conversation, 'whatsapp', 'Canal WhatsApp : réponses courtes, sans tableau ni markdown lourd.');

        $liens = collect($reponse->actions ?? [])->pluck('boutons')->flatten(1)->filter()
            ->map(fn (array $bouton): string => ($bouton['libelle'] ?? 'Lien').' : '.($bouton['url'] ?? ''));

        $whatsApp->envoyerTexte($numero, trim($reponse->contenu."\n\n".$liens->implode("\n")));
    }
}
