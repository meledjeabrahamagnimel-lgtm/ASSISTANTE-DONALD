<?php

namespace Modules\Core\Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class MotDePasseTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_reponse_ne_revele_pas_si_le_compte_existe(): void
    {
        Notification::fake();
        $utilisateur = User::factory()->create();

        $existant = $this->from(route('core.mot-de-passe.demande'))->post(route('core.mot-de-passe.envoyer'), ['email' => $utilisateur->email]);
        $inconnu = $this->from(route('core.mot-de-passe.demande'))->post(route('core.mot-de-passe.envoyer'), ['email' => 'inconnu@exemple.test']);

        $this->assertSame($existant->getSession()->get('succes'), $inconnu->getSession()->get('succes'));
        Notification::assertSentTo($utilisateur, ResetPassword::class);
    }

    public function test_le_mot_de_passe_se_reinitialise_avec_un_jeton_valide(): void
    {
        Http::fake(['api.pwnedpasswords.com/*' => Http::response('')]);
        $utilisateur = User::factory()->create();
        $jeton = Password::createToken($utilisateur);

        $this->post(route('core.mot-de-passe.reinitialiser'), [
            'token' => $jeton,
            'email' => $utilisateur->email,
            'password' => 'Nouveau-Secret-2026',
            'password_confirmation' => 'Nouveau-Secret-2026',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('Nouveau-Secret-2026', $utilisateur->fresh()->password));
    }

    public function test_un_mot_de_passe_faible_est_refuse(): void
    {
        $utilisateur = User::factory()->create();

        $this->post(route('core.mot-de-passe.reinitialiser'), [
            'token' => Password::createToken($utilisateur),
            'email' => $utilisateur->email,
            'password' => 'court',
            'password_confirmation' => 'court',
        ])->assertSessionHasErrors('password');
    }
}
