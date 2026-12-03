<?php

namespace Modules\Finances\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Core\Support\Outils;
use Modules\Finances\Database\Seeders\FinancesDatabaseSeeder;
use Modules\Finances\Models\Compte;
use Modules\Finances\Services\Tresorerie;
use Tests\TestCase;

class TresorerieTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(FinancesDatabaseSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    public function test_les_soldes_suivent_les_mouvements_et_transferts(): void
    {
        $caisse = Compte::query()->where('code', 'caisse_cabinet')->sole();
        $banque = Compte::query()->where('code', 'banque_boa')->sole();

        $this->post(route('finances.mouvements.store'), ['compte_id' => $banque->id, 'date' => today()->toDateString(), 'sens' => 'encaissement', 'montant' => 500000, 'nature' => 'operation'])->assertSessionHas('succes');
        $this->post(route('finances.transferts.store'), ['source_id' => $banque->id, 'destination_id' => $caisse->id, 'montant' => 100000, 'date' => today()->toDateString()])->assertSessionHas('succes');

        $tresorerie = app(Tresorerie::class);
        $this->assertSame(400000, $tresorerie->soldeActuel($banque->fresh()));
        $this->assertSame(100000, $tresorerie->soldeActuel($caisse->fresh()));
    }

    public function test_un_transfert_entre_cabinet_et_perso_est_refuse(): void
    {
        $this->post(route('finances.transferts.store'), [
            'source_id' => Compte::query()->where('code', 'banque_boa')->value('id'),
            'destination_id' => Compte::query()->where('code', 'caisse_perso')->value('id'),
            'montant' => 1000,
            'date' => today()->toDateString(),
        ])->assertSessionHas('alerte');

        $this->assertDatabaseCount('mouvements', 0);
    }

    public function test_les_feux_du_budget(): void
    {
        $this->assertSame('vert', Tresorerie::signal('decaissement', 4));
        $this->assertSame('orange', Tresorerie::signal('decaissement', 12));
        $this->assertSame('rouge', Tresorerie::signal('decaissement', 20));
        $this->assertSame('vert', Tresorerie::signal('encaissement', 20));
    }

    public function test_un_mouvement_propose_par_donalde_attend_validation(): void
    {
        app(Outils::class)->get('proposer_mouvement')->executer([
            'compte' => 'caisse_cabinet', 'sens' => 'decaissement', 'montant' => 25000, 'poste' => 'Carburant',
        ]);

        $this->assertDatabaseHas('mouvements', ['montant' => 25000, 'valide' => false]);
        $this->assertSame(0, app(Tresorerie::class)->soldeActuel(Compte::query()->where('code', 'caisse_cabinet')->sole()));
    }
}
