<?php

namespace Modules\PlanDeMatch\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\PlanDeMatch\Models\Routine;
use Tests\TestCase;

class RoutineTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_chaine_compte_les_jours_consecutifs(): void
    {
        $routine = Routine::query()->create(['pole' => 'spirituel', 'intitule' => 'Prière du matin', 'demarree_le' => today()->subDays(10)]);

        foreach ([3, 2, 1, 0] as $joursAvant) {
            $routine->pointer(today()->subDays($joursAvant));
        }

        $this->assertSame(4, $routine->chaine());
    }

    public function test_trente_jours_tenus_ancrent_la_routine(): void
    {
        $routine = Routine::query()->create(['pole' => 'sante', 'intitule' => 'Marche', 'demarree_le' => today()->subDays(40)]);

        for ($jour = 29; $jour >= 0; $jour--) {
            $routine->pointer(today()->subDays($jour));
        }

        $this->assertSame('ancree', $routine->fresh()->etat);
    }
}
