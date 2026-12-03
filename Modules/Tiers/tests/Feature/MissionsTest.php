<?php

namespace Modules\Tiers\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Modules\Core\Support\Rubriques;
use Modules\Tiers\Enums\Periodicite;
use Modules\Tiers\Enums\StatutMission;
use Modules\Tiers\Enums\TypeMission;
use Modules\Tiers\Models\Mission;
use Modules\Tiers\Models\Tiers;
use Modules\Tiers\Outils\EcheancesMissions;
use Modules\Tiers\Outils\RechercherTiers;
use Tests\TestCase;

class MissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_ajouter_une_mission_fiscale_a_un_client(): void
    {
        $client = Tiers::factory()->create(['raison_sociale' => 'Groupe Akwaba']);

        $this->post(route('tiers.missions.store', $client), [
            'type' => 'fiscalite',
            'statut' => 'en_cours',
            'periodicite' => 'mensuelle',
            'exercice' => 2026,
            'honoraires' => 200000,
            'prochaine_echeance' => '2026-12-15',
            'echeance_libelle' => 'Déclaration TVA',
        ])->assertRedirect(route('tiers.show', $client));

        $mission = $client->missions()->firstOrFail();
        $this->assertSame(TypeMission::Fiscalite, $mission->type);
        $this->get(route('tiers.show', $client))->assertOk()->assertSee('Fiscalité')->assertSee('Déclaration TVA');
    }

    public function test_les_regles_de_saisie_sont_controlees(): void
    {
        $client = Tiers::factory()->create();

        $this->post(route('tiers.missions.store', $client), ['type' => 'astrologie', 'statut' => 'en_cours', 'periodicite' => 'annuelle'])
            ->assertSessionHasErrors('type');
        $this->post(route('tiers.missions.store', $client), ['type' => 'audit', 'statut' => 'en_cours', 'periodicite' => 'annuelle', 'debut' => '2026-06-01', 'fin' => '2026-01-01'])
            ->assertSessionHasErrors('fin');
        $this->assertSame(0, Mission::query()->count());
    }

    public function test_traiter_une_echeance_passe_a_la_suivante_ou_termine_la_mission(): void
    {
        $mensuelle = Mission::factory()->create(['prochaine_echeance' => '2026-12-15']);
        $this->post(route('tiers.missions.echeance', $mensuelle))->assertSessionHas('succes');
        $this->assertSame('2027-01-15', $mensuelle->fresh()->prochaine_echeance->toDateString());

        $audit = Mission::factory()->audit()->create(['prochaine_echeance' => '2026-12-20']);
        $this->post(route('tiers.missions.echeance', $audit));
        $this->assertSame(StatutMission::Terminee, $audit->fresh()->statut);
        $this->assertNull($audit->fresh()->prochaine_echeance);
    }

    public function test_filtrer_les_clients_par_metier_suivi(): void
    {
        Mission::factory()->fiscalite()->for(Tiers::factory()->state(['raison_sociale' => 'Cacao Export']))->create();
        Mission::factory()->for(Tiers::factory()->state(['raison_sociale' => 'Banane Plus']))->create();

        $this->get(route('tiers.clients', ['mission' => 'fiscalite']))->assertOk()
            ->assertSee('Cacao Export')->assertDontSee('Banane Plus');
    }

    public function test_le_portefeuille_signale_les_retards(): void
    {
        Mission::factory()->for(Tiers::factory()->state(['raison_sociale' => 'Retard SARL']))->create(['prochaine_echeance' => today()->subDays(3)]);
        Mission::factory()->for(Tiers::factory()->state(['raison_sociale' => 'A Jour SA']))->create(['prochaine_echeance' => today()->addDays(20)]);

        $this->get(route('tiers.missions.index'))->assertOk()->assertSee('Retard SARL')->assertSee('A Jour SA')->assertSee('en retard');
        $this->get(route('tiers.missions.index', ['echeance' => 'retard']))->assertOk()->assertSee('Retard SARL')->assertDontSee('A Jour SA');
    }

    public function test_le_briefing_et_les_outils_de_donalde_connaissent_les_echeances(): void
    {
        $client = Tiers::factory()->create(['raison_sociale' => 'Cabinet Test', 'regime_fiscal' => 'rni', 'mois_cloture' => 12]);
        Mission::factory()->fiscalite()->for($client)->create(['prochaine_echeance' => today()->addDays(2)]);
        Mission::factory()->for($client)->create(['prochaine_echeance' => today()->addDays(40)]);

        $rubriques = collect(app(Rubriques::class)->pour('briefing', Carbon::today()));
        $echeances = $rubriques->firstWhere('cle', 'missions');
        $this->assertCount(1, $echeances['lignes']);
        $this->assertStringContainsString('Déclaration TVA', $echeances['lignes'][0]);

        $resultat = app(EcheancesMissions::class)->executer(['jours' => 7]);
        $this->assertCount(1, $resultat['echeances']);
        $this->assertSame('Fiscalité', $resultat['echeances'][0]['metier']);

        $fiche = app(RechercherTiers::class)->executer(['recherche' => 'Cabinet Test'])['tiers'][0];
        $this->assertCount(2, $fiche['missions']);
        $this->assertSame('Réel normal (RNI)', $fiche['regime_fiscal']);
        $this->assertSame(Periodicite::Mensuelle, Mission::query()->first()->periodicite);
    }
}
