<?php

namespace Modules\Integrations\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Http;
use Modules\Core\Models\Setting;
use Modules\Integrations\Notifications\CanalWhatsApp;
use Modules\Integrations\Services\WhatsApp;
use Tests\TestCase;

class RappelWhatsAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'integrations.whatsapp.jeton' => 'jeton',
            'integrations.whatsapp.numero_id' => '123',
            'integrations.whatsapp.proprietaire' => '+225 07 00 00 00 01',
            'integrations.whatsapp.modele_rituel' => 'donalde_rituel',
        ]);
        Http::fake(['graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.1']]])]);
    }

    public function test_dans_les_24_heures_donalde_ecrit_librement(): void
    {
        app(WhatsApp::class)->noterMessageProprietaire();

        $mode = app(WhatsApp::class)->prevenirProprietaire("*Briefing*\n\nTrois urgences.", 'Briefing', 'Trois urgences.');

        $this->assertSame('texte', $mode);
        Http::assertSent(fn (Request $r): bool => $r['type'] === 'text' && $r['to'] === '2250700000001');
    }

    public function test_hors_fenetre_donalde_utilise_le_modele_approuve(): void
    {
        Setting::ecrire('whatsapp.dernier_message_proprietaire', time() - 2 * 86400);

        $mode = app(WhatsApp::class)->prevenirProprietaire('texte', 'Rapport du soir', "Ligne 1\nLigne 2");

        $this->assertSame('modele', $mode);
        Http::assertSent(fn (Request $r): bool => $r['type'] === 'template'
            && $r['template']['name'] === 'donalde_rituel'
            && $r['template']['components'][0]['parameters'][1]['text'] === 'Ligne 1 · Ligne 2');
    }

    public function test_sans_modele_ni_fenetre_rien_n_est_envoye(): void
    {
        config(['integrations.whatsapp.modele_rituel' => null]);

        $this->assertSame('impossible', app(WhatsApp::class)->prevenirProprietaire('texte', 'Titre', 'Résumé'));
        Http::assertNothingSent();
    }

    public function test_le_canal_whatsapp_est_disponible_pour_les_rituels(): void
    {
        $this->assertInstanceOf(CanalWhatsApp::class, app(ChannelManager::class)->driver('whatsapp'));
    }
}
