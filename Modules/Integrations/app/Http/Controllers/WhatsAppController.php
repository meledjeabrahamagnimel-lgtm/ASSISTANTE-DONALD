<?php

namespace Modules\Integrations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Modules\Integrations\Jobs\TraiterMessageWhatsApp;
use Modules\Integrations\Services\WhatsApp;

class WhatsAppController extends Controller
{
    /**
     * Vérification du webhook par Meta (hub.challenge).
     */
    public function verifier(Request $request): Response
    {
        $attendu = (string) config('integrations.whatsapp.jeton_verification');

        abort_unless(
            $attendu !== '' && $request->query('hub_mode') === 'subscribe' && hash_equals($attendu, (string) $request->query('hub_verify_token')),
            403
        );

        return response((string) $request->query('hub_challenge'));
    }

    public function recevoir(Request $request, WhatsApp $whatsApp): JsonResponse
    {
        abort_unless($whatsApp->signatureValide($request->getContent(), $request->header('X-Hub-Signature-256')), 403);

        foreach ($request->input('entry', []) as $entree) {
            foreach ($entree['changes'] ?? [] as $changement) {
                foreach ($changement['value']['messages'] ?? [] as $message) {
                    if (! $whatsApp->estLeProprietaire((string) ($message['from'] ?? ''))) {
                        Log::info('WhatsApp : message ignoré (expéditeur non autorisé).');

                        continue;
                    }

                    $whatsApp->noterMessageProprietaire();
                    TraiterMessageWhatsApp::dispatch($message);
                }
            }
        }

        return response()->json(['ok' => true]);
    }
}
