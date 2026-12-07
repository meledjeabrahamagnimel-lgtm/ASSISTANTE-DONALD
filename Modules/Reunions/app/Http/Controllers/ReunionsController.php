<?php

namespace Modules\Reunions\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Assistant\Contracts\Transcription;
use Modules\Assistant\Services\Donald;
use Modules\Core\Enums\Pole;
use Modules\Core\Models\AuditLog;
use Modules\Reunions\Contracts\RedacteurRapport;
use Modules\Reunions\Enums\StatutReunion;
use Modules\Reunions\Jobs\GenererRapport;
use Modules\Reunions\Jobs\TranscrireMorceau;
use Modules\Reunions\Models\Reunion;
use Modules\Reunions\Models\SegmentReunion;
use Modules\Taches\Models\Tache;
use Throwable;

class ReunionsController extends Controller
{
    /** Types audio produits par MediaRecorder (Chrome, Edge, Firefox, Safari). */
    private const TYPES_AUDIO = ['audio/webm', 'video/webm', 'audio/ogg', 'audio/mp4', 'video/mp4', 'audio/mpeg', 'audio/wav', 'audio/x-wav'];

    public function index(Transcription $transcription, RedacteurRapport $redacteur): View
    {
        return view('reunions::pages.index', [
            'enCours' => Reunion::query()->where('statut', StatutReunion::EnCours)->latest('debut_at')->first(),
            'reunions' => Reunion::query()->where('statut', '!=', StatutReunion::EnCours)->latest('debut_at')->paginate(15),
            'modeServeur' => $transcription->estConfiguree(),
            'moteur' => $redacteur->estDisponible(),
        ]);
    }

    public function store(Request $request, Transcription $transcription): RedirectResponse
    {
        $donnees = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'pole' => ['required', Rule::enum(Pole::class)],
            'participants' => ['nullable', 'string', 'max:1000'],
        ]);

        $enCours = Reunion::query()->where('statut', StatutReunion::EnCours)->first();
        if ($enCours) {
            return redirect()->route('reunions.show', $enCours)->with('alerte', 'Une réunion est déjà en cours : terminez-la avant d’en commencer une autre.');
        }

        $reunion = Reunion::query()->create($donnees + [
            'user_id' => $request->user()?->id,
            'statut' => StatutReunion::EnCours,
            'mode_transcription' => $transcription->estConfiguree() ? SegmentReunion::SERVEUR : SegmentReunion::NAVIGATEUR,
            'debut_at' => now(),
        ]);
        AuditLog::noter('reunion.commencee', $reunion, ['titre' => $reunion->titre]);

        // Le clic sur « Démarrer l'enregistrement » ouvre aussi le micro sur la page suivante.
        return redirect()->route('reunions.show', $reunion)->with('demarrer', true);
    }

    public function show(Reunion $reunion): View
    {
        if ($reunion->estEnCours()) {
            return view('reunions::pages.direct', [
                'reunion' => $reunion,
                'configuration' => $reunion->configurationEnregistreur(),
                'derniersSegments' => $reunion->segments()->where('source', SegmentReunion::NAVIGATEUR)->orderByDesc('sequence')->limit(20)->get()->reverse()->values(),
            ]);
        }

        return view('reunions::pages.rapport', ['reunion' => $reunion]);
    }

    /**
     * Phrases reconnues par le navigateur, envoyées par lots. Un lot renvoyé
     * deux fois (connexion coupée) n'est enregistré qu'une fois.
     */
    public function segments(Request $request, Reunion $reunion): JsonResponse
    {
        if (! $reunion->estEnCours()) {
            return response()->json(['ok' => false, 'message' => 'Réunion terminée.'], 409);
        }

        $donnees = $request->validate([
            'segments' => ['required', 'array', 'max:300'],
            'segments.*.sequence' => ['required', 'integer', 'min:1'],
            'segments.*.debut' => ['required', 'integer', 'min:0', 'max:172800'],
            'segments.*.texte' => ['required', 'string', 'max:5000'],
        ]);

        $maintenant = now();
        $lignes = collect($donnees['segments'])->map(fn (array $s): array => [
            'reunion_id' => $reunion->id,
            'source' => SegmentReunion::NAVIGATEUR,
            'sequence' => (int) $s['sequence'],
            'debut_seconde' => (int) $s['debut'],
            'texte' => trim($s['texte']),
            'created_at' => $maintenant,
            'updated_at' => $maintenant,
        ])->filter(fn (array $l): bool => $l['texte'] !== '')->values()->all();

        SegmentReunion::query()->insertOrIgnore($lignes);
        $reunion->touch();

        return response()->json(['ok' => true, 'recus' => count($lignes)]);
    }

    /**
     * Morceau audio (environ 60 s) transcrit ensuite par le serveur.
     */
    public function audio(Request $request, Reunion $reunion, Transcription $transcription): JsonResponse
    {
        if (! $reunion->estEnCours()) {
            return response()->json(['ok' => false, 'message' => 'Réunion terminée.'], 409);
        }
        if ($reunion->mode_transcription !== SegmentReunion::SERVEUR || ! $transcription->estConfiguree()) {
            return response()->json(['ok' => false, 'message' => 'Transcription serveur non configurée.'], 422);
        }

        $donnees = $request->validate([
            'audio' => ['required', 'file', 'mimetypes:'.implode(',', self::TYPES_AUDIO), 'max:'.config('reunions.audio.taille_max_ko', 20480)],
            'debut' => ['required', 'integer', 'min:0', 'max:172800'],
            'duree' => ['required', 'integer', 'min:1', 'max:600'],
        ]);

        $sequence = (int) $donnees['debut'] + 1;
        $extension = $request->file('audio')->guessExtension() ?: 'webm';
        $chemin = $request->file('audio')->storeAs($reunion->dossierAudio(), "{$sequence}.{$extension}", 'local');

        TranscrireMorceau::dispatch($reunion->id, $sequence, $chemin, (int) $donnees['debut'], (int) $donnees['duree']);

        return response()->json(['ok' => true]);
    }

    public function terminer(Reunion $reunion): RedirectResponse
    {
        if ($reunion->estEnCours()) {
            $reunion->update(['statut' => StatutReunion::Redaction, 'fin_at' => now()]);
            AuditLog::noter('reunion.terminee', $reunion, ['duree' => $reunion->duree()]);
            GenererRapport::dispatch($reunion->id);
        }

        return redirect()->route('reunions.show', $reunion)->with('succes', 'Réunion terminée : Donald rédige le compte rendu.');
    }

    public function regenerer(Reunion $reunion): RedirectResponse
    {
        if (! $reunion->estEnCours()) {
            $reunion->update(['statut' => StatutReunion::Redaction]);
            GenererRapport::dispatch($reunion->id);
        }

        return redirect()->route('reunions.show', $reunion)->with('succes', 'Donald rédige à nouveau le compte rendu.');
    }

    public function etat(Reunion $reunion): JsonResponse
    {
        return response()->json(['statut' => $reunion->statut->value]);
    }

    public function transcription(Reunion $reunion): View
    {
        return view('reunions::pages.transcription', [
            'reunion' => $reunion,
            'segments' => $reunion->segments()->orderBy('debut_seconde')->orderBy('id')->paginate(300),
        ]);
    }

    /**
     * Transforme les actions du compte rendu en tâches (le clic vaut validation).
     */
    public function creerTaches(Reunion $reunion): RedirectResponse
    {
        if ($reunion->taches_creees_at !== null) {
            return back()->with('alerte', 'Les tâches de cette réunion ont déjà été créées.');
        }

        $actions = $reunion->actions();
        foreach ($actions as $action) {
            $echeance = $this->date($action['echeance'] ?? null);

            Tache::query()->create([
                'titre' => mb_substr($action['quoi'], 0, 250),
                'pole' => $reunion->pole,
                'interlocuteur' => filled($action['qui'] ?? null) ? mb_substr((string) $action['qui'], 0, 150) : null,
                'echeance_at' => $echeance,
                'description' => 'Issue de la réunion « '.$reunion->titre.' » du '.$reunion->debut_at->format('d/m/Y').'.'
                    .($echeance === null && filled($action['echeance'] ?? null) ? ' Échéance évoquée : '.$action['echeance'].'.' : ''),
                'source' => 'reunion',
                'reference_externe' => 'reunion:'.$reunion->id,
            ]);
        }

        $reunion->update(['taches_creees_at' => now()]);
        AuditLog::noter('reunion.taches_creees', $reunion, ['nombre' => count($actions)]);

        return back()->with('succes', count($actions).' tâche(s) créée(s) à partir du compte rendu.');
    }

    /**
     * « Demander à Donald de travailler sur cette réunion » : la demande part
     * dans une nouvelle discussion, avec la réunion en contexte, et l'on ouvre
     * cette discussion. Donald propose ; rien n'est envoyé à un tiers.
     */
    public function demander(Request $request, Reunion $reunion, Donald $donald): RedirectResponse
    {
        $demande = trim($request->validate(['demande' => ['required', 'string', 'max:2000']])['demande']);

        $message = "À propos de la réunion « {$reunion->titre} » (réunion n° {$reunion->id}, du {$reunion->debut_at->format('d/m/Y à H\hi')}, "
            .mb_strtolower($reunion->statut->libelle()).") : {$demande}\n\n"
            ."Lis d'abord cette réunion avec l'outil lire_reunions (identifiant {$reunion->id}) : compte rendu et extraits de la transcription.";

        $reponse = $donald->demander($message);
        $reponse->conversation?->update(['titre' => mb_substr('Réunion « '.$reunion->titre.' » : '.$demande, 0, 120)]);
        AuditLog::noter('reunion.demande_donald', $reunion, ['conversation' => $reponse->conversation_id]);

        return redirect()->route('assistant.index', ['conversation' => $reponse->conversation_id]);
    }

    public function destroy(Reunion $reunion): RedirectResponse
    {
        Storage::disk('local')->deleteDirectory($reunion->dossierAudio());
        AuditLog::noter('reunion.supprimee', $reunion, ['titre' => $reunion->titre]);
        $reunion->delete();

        return redirect()->route('reunions.index')->with('succes', 'Réunion supprimée.');
    }

    private function date(?string $texte): ?Carbon
    {
        if (blank($texte) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($texte))) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', trim($texte))->setTime(12, 0);
        } catch (Throwable) {
            return null;
        }
    }
}
