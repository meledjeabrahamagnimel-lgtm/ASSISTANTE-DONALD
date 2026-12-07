<?php

namespace Modules\Administration\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Modules\Administration\Services\JournalTechnique;
use Modules\Core\Enums\Role;
use Modules\Core\Http\Middleware\ExigerConfirmationRecente;
use Modules\Core\Models\Mesure;
use Modules\Core\Support\Navigation;
use Modules\Core\Support\Totp;
use Tests\TestCase;

/**
 * Le super administrateur gère la plateforme ; l'administrateur utilise l'application.
 */
class EspacesTest extends TestCase
{
    use RefreshDatabase;

    private function superAdmin(): User
    {
        $admin = User::factory()->create(['role' => Role::SuperAdmin]);
        $secret = $admin->preparerDoubleAuth();
        $admin->confirmerDoubleAuth(Totp::code($secret, Totp::pasCourant()));

        return $admin;
    }

    public function test_le_super_administrateur_n_entre_pas_dans_l_application(): void
    {
        $this->actingAs($this->superAdmin());

        foreach (['core.aujourdhui', 'taches.index', 'agenda.index', 'finances.index', 'assistant.index', 'core.notifications', 'core.reglages'] as $route) {
            $this->get(route($route))->assertRedirect(route('admin.index'));
        }

        $this->post(route('taches.store'), ['titre' => 'Intrusion'])->assertForbidden();
        $this->get(route('core.securite'))->assertOk();
    }

    public function test_chacun_voit_son_propre_menu(): void
    {
        $this->actingAs($this->superAdmin());
        $cles = array_column(app(Navigation::class)->elements(), 'cle');
        $this->assertContains('admin-performances', $cles);
        $this->assertContains('securite', $cles);
        $this->assertNotContains('taches', $cles);
        $this->assertNotContains('assistant', $cles);

        $this->actingAs(User::factory()->create());
        $cles = array_column(app(Navigation::class)->elements(), 'cle');
        $this->assertContains('taches', $cles);
        $this->assertNotContains('administration', $cles);
        $this->assertNotContains('connexions', $cles);
    }

    public function test_la_page_d_etat_des_services_est_reservee_au_super_administrateur(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('integrations.connexions'))->assertNotFound();

        $this->actingAs($this->superAdmin());
        $this->get(route('integrations.connexions'))->assertOk();
    }

    public function test_les_pages_de_surveillance_s_affichent(): void
    {
        Mesure::query()->create(['type' => 'moteur', 'libelle' => 'Réponse de Claude', 'duree_ms' => 1800, 'succes' => true]);
        Mesure::query()->create(['type' => 'page', 'libelle' => 'GET taches.index', 'duree_ms' => 90, 'succes' => false, 'statut' => 500]);
        $this->actingAs($this->superAdmin())->withSession([ExigerConfirmationRecente::CLE => time()]);

        $this->get(route('admin.performances.index'))->assertOk()->assertSee('Réponse de Claude')->assertSee('1 800');
        $this->get(route('admin.logs.index'))->assertOk();
        $this->get(route('admin.fonctionnalites.index'))->assertOk()->assertSee('Courriels');
        $this->assertGreaterThan(0, Mesure::query()->where('type', 'page')->where('libelle', 'GET admin.performances.index')->count());
    }

    public function test_un_module_socle_ne_se_suspend_pas(): void
    {
        $this->actingAs($this->superAdmin())->withSession([ExigerConfirmationRecente::CLE => time()]);

        $this->post(route('admin.fonctionnalites.basculer', 'Core'))->assertNotFound();
    }

    public function test_le_journal_technique_masque_les_secrets(): void
    {
        $dossier = storage_path('framework/testing/logs-'.uniqid());
        File::ensureDirectoryExists($dossier);
        File::put($dossier.'/laravel.log', "[2026-12-07 10:00:00] local.ERROR: Échec API avec la clé sk-ant-abc123XYZ et password=Secret-2030 {\"token\":\"abcdef\"}\n#0 trace\n[2026-12-07 10:01:00] local.INFO: Tout va bien\n");

        $entrees = (new JournalTechnique($dossier))->derniers('error');

        $this->assertCount(1, $entrees);
        $this->assertStringNotContainsString('abc123XYZ', $entrees[0]['message']);
        $this->assertStringNotContainsString('Secret-2030', $entrees[0]['message']);
        $this->assertStringNotContainsString('abcdef', $entrees[0]['message']);
        $this->assertSame('#0 trace', $entrees[0]['details']);

        File::deleteDirectory($dossier);
    }
}
