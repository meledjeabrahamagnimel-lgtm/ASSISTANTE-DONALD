<?php

namespace Modules\Taches\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Core\Support\Outils;
use Modules\Taches\Enums\StatutTache;
use Modules\Taches\Models\Tache;
use Tests\TestCase;

class TacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_creer_puis_cocher_une_tache(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('taches.store'), ['titre' => 'Préparer la paie', 'pole' => 'cabinet', 'priorite' => 1])->assertRedirect();
        $tache = Tache::query()->sole();

        $this->post(route('taches.basculer', $tache))->assertRedirect();

        $this->assertSame(StatutTache::Faite, $tache->fresh()->statut);
    }

    public function test_donalde_cree_une_tache_par_son_outil(): void
    {
        app(Outils::class)->get('creer_tache')->executer(['titre' => 'Appeler le pasteur', 'pole' => 'eglise', 'priorite' => 2]);

        $this->assertDatabaseHas('taches', ['titre' => 'Appeler le pasteur', 'pole' => 'eglise']);
    }
}
