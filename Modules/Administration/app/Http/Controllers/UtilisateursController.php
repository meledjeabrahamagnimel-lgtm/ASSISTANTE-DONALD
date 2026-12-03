<?php

namespace Modules\Administration\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Core\Enums\Role;
use Modules\Core\Models\AuditLog;

/**
 * Comptes d'accès : création par invitation (lien de définition du mot de passe),
 * rôles, désactivation, réinitialisation de la double authentification.
 */
class UtilisateursController extends Controller
{
    public function index(): View
    {
        return view('administration::pages.utilisateurs', [
            'utilisateurs' => User::query()->orderBy('name')->get(),
            'roles' => collect(Role::cases())->mapWithKeys(fn (Role $r): array => [$r->value => $r->libelle()])->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::enum(Role::class)],
        ], [], ['name' => 'nom']);

        $utilisateur = User::query()->create(['name' => $donnees['name'], 'email' => $donnees['email'], 'password' => Str::password(32)]);
        $utilisateur->forceFill(['role' => $donnees['role'], 'actif' => true])->save();
        Password::sendResetLink(['email' => $utilisateur->email]);
        AuditLog::noter('administration.utilisateur_cree', $utilisateur, ['role' => $donnees['role']]);

        return back()->with('succes', 'Compte créé : un lien pour définir le mot de passe a été envoyé.');
    }

    public function update(Request $request, User $utilisateur): RedirectResponse
    {
        $donnees = $request->validate([
            'role' => ['required', Rule::enum(Role::class)],
            'actif' => ['required', 'boolean'],
        ]);

        $role = Role::from($donnees['role']);
        $retireAdmin = $utilisateur->estSuperAdmin() && ($role !== Role::SuperAdmin || ! $donnees['actif']);

        if ($utilisateur->is($request->user()) && $retireAdmin) {
            return back()->with('alerte', 'Vous ne pouvez pas retirer vos propres droits d’administration.');
        }

        if ($retireAdmin && User::query()->where('role', Role::SuperAdmin)->where('actif', true)->count() <= 1) {
            return back()->with('alerte', 'Il doit rester au moins un super administrateur actif.');
        }

        $utilisateur->forceFill(['role' => $role, 'actif' => (bool) $donnees['actif']])->save();
        AuditLog::noter('administration.utilisateur_modifie', $utilisateur, ['role' => $role->value, 'actif' => (bool) $donnees['actif']]);

        return back()->with('succes', 'Compte mis à jour.');
    }

    public function reinitialiserDoubleAuth(Request $request, User $utilisateur): RedirectResponse
    {
        abort_if($utilisateur->is($request->user()), 403);

        $utilisateur->desactiverDoubleAuth();
        AuditLog::noter('administration.double_auth_reinitialisee', $utilisateur);

        return back()->with('succes', 'Double authentification réinitialisée : l’utilisateur devra la réactiver.');
    }
}
