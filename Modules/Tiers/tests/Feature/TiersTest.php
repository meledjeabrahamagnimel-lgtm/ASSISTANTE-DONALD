<?php

namespace Modules\Tiers\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Modules\Core\Http\Middleware\ExigerConfirmationRecente;
use Modules\Tiers\Enums\TypeTiers;
use Modules\Tiers\Models\Tiers;
use Modules\Tiers\Outils\RechercherTiers;
use Tests\TestCase;

class TiersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_les_listes_separent_clients_et_fournisseurs(): void
    {
        Tiers::factory()->create(['raison_sociale' => 'Société Ivoirienne de Banque']);
        Tiers::factory()->fournisseur()->create(['raison_sociale' => 'Papeterie du Plateau']);

        $this->get(route('tiers.clients'))->assertOk()->assertSee('Société Ivoirienne de Banque')->assertDontSee('Papeterie du Plateau');
        $this->get(route('tiers.fournisseurs'))->assertOk()->assertSee('Papeterie du Plateau')->assertDontSee('Société Ivoirienne de Banque');
        $this->get(route('tiers.clients', ['q' => 'banque']))->assertOk()->assertSee('Société Ivoirienne de Banque');
    }

    public function test_creer_une_fiche_puis_noter_un_echange(): void
    {
        $this->post(route('tiers.store'), [
            'type' => 'client',
            'raison_sociale' => 'Groupe Akwaba',
            'telephone' => '+225 07 00 00 00 00',
            'delai_paiement' => 45,
        ])->assertRedirect();

        $tiers = Tiers::query()->where('raison_sociale', 'Groupe Akwaba')->firstOrFail();
        $this->assertSame(TypeTiers::Client, $tiers->type);

        $this->post(route('tiers.interactions.store', $tiers), ['date' => '2026-12-03', 'nature' => 'facture', 'resume' => 'Facture mission audit', 'montant' => 1500000])
            ->assertSessionHas('succes');

        $this->get(route('tiers.show', $tiers))->assertOk()->assertSee('Facture mission audit')->assertSee('1 500 000');
    }

    public function test_une_fiche_invalide_est_refusee(): void
    {
        $this->post(route('tiers.store'), ['type' => 'inconnu', 'raison_sociale' => '', 'telephone' => '<script>'])
            ->assertSessionHasErrors(['type', 'raison_sociale', 'telephone']);
    }

    public function test_les_coordonnees_bancaires_sont_chiffrees_et_protegees(): void
    {
        $tiers = Tiers::factory()->fournisseur()->create(['coordonnees_bancaires' => 'CI93 CI0080 1112 3456 7890']);

        $this->assertStringNotContainsString('3456', (string) DB::table('tiers')->where('id', $tiers->id)->value('coordonnees_bancaires'));
        $this->get(route('tiers.coordonnees', $tiers))->assertRedirect(route('core.confirmation'));
        $this->get(route('tiers.show', $tiers))->assertOk()->assertDontSee('CI93 CI0080')->assertSee('7890');
        $this->withSession([ExigerConfirmationRecente::CLE => time()])->get(route('tiers.coordonnees', $tiers))->assertOk()->assertSee('CI93');
    }

    public function test_l_outil_de_donalde_ne_renvoie_pas_les_coordonnees_bancaires(): void
    {
        Tiers::factory()->fournisseur()->create(['raison_sociale' => 'Imprimerie Nationale', 'coordonnees_bancaires' => 'CI93 SECRET 0001']);

        $resultat = app(RechercherTiers::class)->executer(['recherche' => 'imprimerie']);

        $this->assertCount(1, $resultat['tiers']);
        $this->assertStringNotContainsString('SECRET', json_encode($resultat));
    }
}
