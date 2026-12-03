<?php

namespace Modules\Integrations\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Client minimal de l'API WhatsApp Cloud.
 */
class WhatsApp
{
    public function estConfigure(): bool
    {
        return filled(config('integrations.whatsapp.jeton')) && filled(config('integrations.whatsapp.numero_id'));
    }

    /**
     * Seul le propriétaire peut converser avec Donalde par WhatsApp.
     */
    public function estLeProprietaire(string $numero): bool
    {
        $proprietaire = preg_replace('/\D/', '', (string) config('integrations.whatsapp.proprietaire'));

        return $proprietaire !== '' && preg_replace('/\D/', '', $numero) === $proprietaire;
    }

    public function signatureValide(string $contenu, ?string $signature): bool
    {
        $secret = (string) config('integrations.whatsapp.secret_app');
        if ($secret === '' || ! $signature) {
            return false;
        }

        return hash_equals('sha256='.hash_hmac('sha256', $contenu, $secret), $signature);
    }

    public function envoyerTexte(string $numero, string $texte): void
    {
        $this->client()->post(config('integrations.whatsapp.numero_id').'/messages', [
            'messaging_product' => 'whatsapp',
            'to' => preg_replace('/\D/', '', $numero),
            'type' => 'text',
            'text' => ['body' => Str::limit($texte, 4000)],
        ])->throw();
    }

    /**
     * Télécharge un média (note vocale) et renvoie son chemin local.
     */
    public function telechargerMedia(string $mediaId): string
    {
        $url = $this->client()->get($mediaId)->throw()->json('url');
        $contenu = $this->client()->get($url)->throw()->body();
        $chemin = 'whatsapp/'.$mediaId.'.ogg';
        Storage::disk('local')->put($chemin, $contenu);

        return Storage::disk('local')->path($chemin);
    }

    private function client(): PendingRequest
    {
        return Http::withToken((string) config('integrations.whatsapp.jeton'))
            ->baseUrl('https://graph.facebook.com/'.config('integrations.whatsapp.version').'/')
            ->timeout(30)
            ->retry(2, 500, throw: false);
    }
}
