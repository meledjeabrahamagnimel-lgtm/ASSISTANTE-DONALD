<?php

namespace Modules\Rituels\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Modules\Rituels\Models\Rapport;
use Modules\Rituels\Notifications\RituelNotification;
use Modules\Rituels\Providers\RituelsServiceProvider;
use Modules\Taches\Models\Tache;
use Tests\TestCase;

class RituelTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_briefing_rassemble_les_rubriques_et_notifie(): void
    {
        Notification::fake();
        $proprietaire = User::factory()->create();
        Tache::factory()->create(['titre' => 'Déposer la DSF', 'pole' => 'cabinet', 'priorite' => 1, 'echeance_at' => now()]);

        $this->artisan('donalde:rituel', ['type' => 'briefing'])->assertSuccessful();

        $rapport = Rapport::query()->sole();
        $this->assertSame('briefing', $rapport->type);
        $this->assertStringContainsString('Déposer la DSF', $rapport->enTexte());
        Notification::assertSentTo($proprietaire, RituelNotification::class);
    }

    public function test_les_relances_suivent_les_reglages(): void
    {
        $horaires = RituelsServiceProvider::horaires();

        $this->assertSame(['07:00'], $horaires['briefing']);
        $this->assertSame(['09:00', '11:00', '13:00', '15:00', '17:00'], $horaires['relance']);
        $this->assertSame(['18:30'], $horaires['rapport']);
    }

    public function test_lancer_un_rapport_depuis_l_ecran(): void
    {
        Notification::fake();
        $this->actingAs(User::factory()->create());

        $this->post(route('rituels.lancer'), ['type' => 'rapport'])->assertRedirect();

        $this->get(route('rituels.show', Rapport::query()->sole()))->assertOk()->assertSee('Rapport');
    }
}
