<?php

namespace Modules\Agenda\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Agenda\Models\Evenement;
use Tests\TestCase;

class AgendaTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_evenement_sur_un_creneau_protege_est_signale(): void
    {
        $this->actingAs(User::factory()->create());
        Evenement::factory()->protege()->create([
            'titre' => 'Culte',
            'debut_at' => today()->setTime(9, 0),
            'fin_at' => today()->setTime(11, 0),
        ]);

        $this->post(route('agenda.store'), [
            'titre' => 'Rendez-vous client',
            'pole' => 'cabinet',
            'debut_at' => today()->setTime(10, 0)->format('Y-m-d H:i'),
            'fin_at' => today()->setTime(10, 30)->format('Y-m-d H:i'),
        ])->assertSessionHas('alerte');

        $this->assertDatabaseCount('evenements', 2);
    }
}
