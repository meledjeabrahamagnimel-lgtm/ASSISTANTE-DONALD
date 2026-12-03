<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as RegleMotDePasse;
use Illuminate\View\View;
use Modules\Core\Models\AuditLog;

/**
 * Mot de passe oublié : la réponse est identique que le compte existe ou non
 * (pas d'énumération des adresses).
 */
class MotDePasseController extends Controller
{
    public function demande(): View
    {
        return view('core::auth.mot-de-passe-oublie');
    }

    public function envoyerLien(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        Password::sendResetLink($request->only('email'));

        return back()->with('succes', 'Si un compte correspond à cette adresse, un lien de réinitialisation vient d’être envoyé.');
    }

    public function formulaire(Request $request, string $token): View
    {
        return view('core::auth.reinitialiser', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function reinitialiser(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', RegleMotDePasse::min(12)->mixedCase()->numbers()->uncompromised()],
        ], [], ['password' => 'mot de passe']);

        $statut = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $utilisateur, string $motDePasse): void {
                $utilisateur->forceFill(['password' => $motDePasse, 'remember_token' => Str::random(60)])->save();
                AuditLog::noter('securite.mot_de_passe_reinitialise', $utilisateur);
                event(new PasswordReset($utilisateur));
            },
        );

        if ($statut !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Lien invalide ou expiré. Refaites une demande.'])->onlyInput('email');
        }

        return redirect()->route('login')->with('succes', 'Mot de passe modifié. Vous pouvez vous connecter.');
    }
}
