<?php

namespace Modules\Administration\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Modules\Administration\Services\Connexions;
use Modules\Core\Enums\Role;
use Modules\Core\Models\AuditLog;

/**
 * Vue d'ensemble de la plateforme : alertes de configuration, connexions, activité.
 */
class TableauDeBordController extends Controller
{
    public function __invoke(Connexions $connexions): View
    {
        $alertes = array_values(array_filter([
            app()->isProduction() && config('app.debug') ? 'APP_DEBUG est actif en production : le code et la configuration peuvent s’afficher en cas d’erreur.' : null,
            app()->isProduction() && ! config('session.secure') ? 'Cookie de session sans l’attribut Secure : définir SESSION_SECURE_COOKIE=true.' : null,
            ! config('session.encrypt') ? 'Sessions non chiffrées : définir SESSION_ENCRYPT=true.' : null,
            User::query()->where('role', Role::SuperAdmin)->whereNull('two_factor_confirmed_at')->exists() ? 'Un super administrateur n’a pas activé la double authentification.' : null,
        ]));

        $services = collect($connexions->catalogue())->map(function (array $service) use ($connexions): array {
            $sources = array_map(fn (string $cle): ?string => $connexions->source($cle), array_keys($service['champs']));

            return [
                'libelle' => $service['libelle'],
                'icone' => $service['icone'],
                'complet' => ! in_array(null, $sources, true),
                'partiel' => array_filter($sources) !== [],
            ];
        });

        return view('administration::pages.tableau-de-bord', [
            'alertes' => $alertes,
            'services' => $services,
            'indicateurs' => [
                'Utilisateurs actifs' => User::query()->where('actif', true)->count(),
                'Connexions échouées (24 h)' => AuditLog::query()->where('action', 'securite.connexion_echouee')->where('created_at', '>=', now()->subDay())->count(),
                'Tâches de fond en échec' => Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : 0,
                'Actions journalisées (24 h)' => AuditLog::query()->where('created_at', '>=', now()->subDay())->count(),
            ],
            'systeme' => [
                'Environnement' => app()->environment(),
                'PHP' => PHP_VERSION,
                'Laravel' => app()->version(),
                'Base de données' => config('database.default'),
                'File d’attente' => config('queue.default'),
                'Fuseau' => config('app.timezone'),
            ],
            'activite' => AuditLog::query()->with('utilisateur:id,name')->latest('id')->limit(10)->get(),
        ]);
    }
}
