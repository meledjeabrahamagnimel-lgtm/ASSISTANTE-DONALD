<?php

namespace Modules\Integrations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\Agenda\Contracts\SynchroCalendrier;
use Modules\Assistant\Contracts\MoteurDonalde;
use Modules\Assistant\Contracts\SyntheseVocale;
use Modules\Integrations\Contracts\TaskFlow;
use Modules\Integrations\Services\WhatsApp;

/**
 * État des connexions au système d'information (cahier §7).
 */
class ConnexionsController extends Controller
{
    public function __invoke(MoteurDonalde $moteur, SyntheseVocale $voix, SynchroCalendrier $calendrier, WhatsApp $whatsApp, TaskFlow $taskFlow): View
    {
        $connexions = [
            ['nom' => 'Cerveau Claude', 'role' => 'Compréhension, rédaction, appels d’outils', 'actif' => $moteur->estConfigure(), 'cle' => 'ANTHROPIC_API_KEY'],
            ['nom' => 'Voix de Donalde', 'role' => 'Voix clonée (ElevenLabs) — sinon voix du navigateur', 'actif' => filled(config('assistant.voix.cle_api')) && filled(config('assistant.voix.voix_id')), 'cle' => 'ELEVENLABS_API_KEY, ELEVENLABS_VOICE_ID'],
            ['nom' => 'Google Agenda', 'role' => 'Un calendrier par pôle, synchronisé', 'actif' => $calendrier->estConfiguree(), 'cle' => 'GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, GOOGLE_REFRESH_TOKEN'],
            ['nom' => 'WhatsApp', 'role' => 'Parler à Donalde depuis WhatsApp (propriétaire uniquement)', 'actif' => $whatsApp->estConfigure(), 'cle' => 'WHATSAPP_TOKEN, WHATSAPP_PHONE_NUMBER_ID, WHATSAPP_APP_SECRET, WHATSAPP_OWNER_NUMBER'],
            ['nom' => 'TaskFlow', 'role' => 'Dossiers du cabinet, lecture seule', 'actif' => $taskFlow->estConfigure(), 'cle' => 'TASKFLOW_URL, TASKFLOW_TOKEN'],
            ['nom' => 'E-mail', 'role' => 'Envoi des briefings et rapports', 'actif' => config('mail.default') !== 'log', 'cle' => 'MAIL_MAILER, MAIL_HOST…'],
        ];

        $limites = [
            'Facebook, TikTok, Instagram' => 'Les API ne donnent pas accès aux messages privés d’un compte personnel. Donalde prépare les publications et les réponses ; vous publiez.',
            'WhatsApp vers des tiers' => 'Donalde ne contacte jamais un tiers seule : elle prépare un lien wa.me pré-rempli que vous envoyez.',
        ];

        return view('integrations::pages.connexions', compact('connexions', 'limites'));
    }
}
