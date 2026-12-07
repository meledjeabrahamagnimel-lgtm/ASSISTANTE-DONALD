<?php

namespace Modules\Assistant\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Modules\Assistant\Contracts\MoteurDonalde;
use Modules\Assistant\Contracts\SyntheseVocale;
use Modules\Assistant\Models\Conversation;
use Modules\Assistant\Services\Donald;
use Modules\Core\Models\AuditLog;
use Throwable;

class AssistantController extends Controller
{
    public function index(Request $request, MoteurDonalde $moteur, SyntheseVocale $synthese): View
    {
        $conversation = $request->query('conversation')
            ? Conversation::query()->find($request->query('conversation'))
            : null;

        return view('assistant::pages.discussion', [
            'conversation' => $conversation,
            'messages' => $conversation?->messages->map(fn ($m) => ['role' => $m->role, 'contenu' => $m->contenu, 'actions' => $m->actions ?? []])->values() ?? collect(),
            'conversations' => Conversation::query()->latest('updated_at')->limit(12)->get(),
            'moteurPret' => $moteur->estConfigure(),
            'voixClonee' => $synthese->estConfiguree(),
        ]);
    }

    public function envoyer(Request $request, Donald $donalde): JsonResponse|RedirectResponse
    {
        $donnees = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
            'conversation' => ['nullable', 'integer', 'exists:conversations,id'],
        ]);

        $conversation = isset($donnees['conversation']) ? Conversation::query()->find($donnees['conversation']) : null;
        $reponse = $donalde->demander($donnees['message'], $conversation);

        if (! $request->expectsJson()) {
            return redirect()->route('assistant.index', ['conversation' => $reponse->conversation_id]);
        }

        return response()->json([
            'conversation' => $reponse->conversation_id,
            'reponse' => $reponse->contenu,
            'actions' => $reponse->actions ?? [],
        ]);
    }

    public function renommer(Request $request, Conversation $conversation): RedirectResponse
    {
        $titre = $request->validate(['titre' => ['required', 'string', 'max:120']])['titre'];

        $ancien = $conversation->titre;
        $conversation->update(['titre' => trim($titre)]);
        AuditLog::noter('conversation.renommee', $conversation, ['avant' => $ancien, 'apres' => $conversation->titre]);

        $ouverte = $request->integer('ouverte') ?: null;

        return redirect()->route('assistant.index', $ouverte ? ['conversation' => $ouverte] : [])->with('succes', 'Discussion renommée.');
    }

    /**
     * Supprime une discussion et tous ses messages.
     */
    public function supprimer(Request $request, Conversation $conversation): RedirectResponse
    {
        AuditLog::noter('conversation.supprimee', $conversation, ['titre' => $conversation->titre, 'messages' => $conversation->messages()->count()]);
        $conversation->delete();

        // Retour sur la discussion ouverte, sauf si c'est celle qui vient d'être supprimée.
        $ouverte = $request->integer('ouverte') ?: null;
        $parametres = $ouverte && $ouverte !== $conversation->id ? ['conversation' => $ouverte] : [];

        return redirect()->route('assistant.index', $parametres)->with('succes', 'Discussion supprimée.');
    }

    public function voix(Request $request, SyntheseVocale $synthese): Response
    {
        $texte = $request->validate(['texte' => ['required', 'string', 'max:2500']])['texte'];

        if (! $synthese->estConfiguree()) {
            return response()->noContent();
        }

        try {
            return response($synthese->synthetiser($texte), 200, ['Content-Type' => 'audio/mpeg', 'Cache-Control' => 'private, max-age=86400']);
        } catch (Throwable $exception) {
            Log::warning('Donald : synthèse vocale indisponible', ['message' => $exception->getMessage()]);

            return response()->noContent();
        }
    }
}
