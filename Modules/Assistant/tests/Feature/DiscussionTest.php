<?php

namespace Modules\Assistant\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Assistant\Contracts\MoteurDonalde;
use Modules\Assistant\Models\Conversation;
use Modules\Assistant\Services\ExecuteurOutils;
use Modules\Assistant\Support\Reponse;
use Tests\TestCase;

class DiscussionTest extends TestCase
{
    use RefreshDatabase;

    public function test_sans_cle_api_donalde_explique_quoi_configurer(): void
    {
        $this->actingAs(User::factory()->create());

        $this->postJson(route('assistant.envoyer'), ['message' => 'Bonjour'])
            ->assertOk()
            ->assertJsonPath('reponse', fn (string $texte): bool => str_contains($texte, 'ANTHROPIC_API_KEY'));
    }

    public function test_la_conversation_garde_l_historique_et_les_actions(): void
    {
        $this->actingAs(User::factory()->create());
        $this->app->instance(MoteurDonalde::class, new class(app(ExecuteurOutils::class)) implements MoteurDonalde
        {
            public function __construct(private ExecuteurOutils $outils) {}

            public function estConfigure(): bool
            {
                return true;
            }

            public function repondre(Conversation $conversation, string $message, ?string $consigne = null): Reponse
            {
                $resultat = $this->outils->executer('creer_tache', ['titre' => $message, 'pole' => 'famille', 'priorite' => 2]);

                return new Reponse('C’est noté.', [ExecuteurOutils::trace('creer_tache', $resultat)]);
            }
        });

        $premiere = $this->postJson(route('assistant.envoyer'), ['message' => 'Acheter les fournitures'])->assertOk()->json();
        $this->postJson(route('assistant.envoyer'), ['message' => 'Réunion parents', 'conversation' => $premiere['conversation']])->assertOk();

        $this->assertSame('creer_tache', $premiere['actions'][0]['outil']);
        $this->assertSame(4, Conversation::query()->sole()->messages()->count());
        $this->assertDatabaseCount('taches', 2);
    }

    public function test_chaque_outil_a_un_schema_valide(): void
    {
        foreach (app(ExecuteurOutils::class)->definitions() as $definition) {
            $this->assertMatchesRegularExpression('/^[a-z_]{3,64}$/', $definition['name']);
            $this->assertSame('object', $definition['inputSchema']['type']);
        }
    }
}
