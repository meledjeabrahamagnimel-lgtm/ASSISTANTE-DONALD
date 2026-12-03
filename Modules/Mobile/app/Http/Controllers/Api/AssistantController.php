<?php

namespace Modules\Mobile\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Assistant\Models\Conversation;
use Modules\Assistant\Services\Donalde;

/**
 * Parler à Donalde depuis le mobile (texte ; la voix est transcrite sur l'appareil).
 * Donalde propose : les actions sensibles restent à valider par l'utilisateur.
 */
class AssistantController extends Controller
{
    public function message(Request $request, Donalde $donalde): JsonResponse
    {
        $donnees = $request->validate([
            'texte' => ['required', 'string', 'max:4000'],
            'conversation_id' => ['nullable', 'integer', 'exists:conversations,id'],
        ]);

        $conversation = isset($donnees['conversation_id']) ? Conversation::query()->find($donnees['conversation_id']) : null;
        $reponse = $donalde->demander($donnees['texte'], $conversation, 'mobile');

        return response()->json([
            'conversation_id' => $reponse->conversation_id,
            'reponse' => $reponse->contenu,
            'actions' => $reponse->actions ?? [],
        ]);
    }
}
