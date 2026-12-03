<?php

namespace Modules\Core\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Modules\Core\Console\CreerAcces;
use Modules\Core\Console\CreerProprietaire;
use Modules\Core\Console\VerifierJournal;
use Modules\Core\Http\Middleware\ExigerConfirmationRecente;
use Modules\Core\Http\Middleware\ExigerDoubleAuth;
use Modules\Core\Http\Middleware\ReserveAuxAdministrateurs;
use Modules\Core\Support\Fcfa;
use Modules\Core\Support\Navigation;
use Modules\Core\Support\Outils;
use Modules\Core\Support\Panneaux;
use Modules\Core\Support\Rubriques;
use Nwidart\Modules\Support\ModuleServiceProvider;

class CoreServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'Core';

    protected string $nameLower = 'core';

    /** @var string[] */
    protected array $commands = [
        CreerProprietaire::class,
        CreerAcces::class,
        VerifierJournal::class,
    ];

    /** @var string[] */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    public function register(): void
    {
        parent::register();

        $this->app->singleton(Navigation::class);
        $this->app->singleton(Panneaux::class);
        $this->app->singleton(Outils::class);
        $this->app->singleton(Rubriques::class);
    }

    public function boot(): void
    {
        parent::boot();

        $this->securiser();

        $navigation = $this->app->make(Navigation::class);
        $navigation->ajouter('aujourdhui', "Aujourd'hui", 'core.aujourdhui', 'soleil', 10, true, groupe: 'pilotage');
        $navigation->ajouter('securite', 'Sécurité', 'core.securite', 'bouclier', 93, groupe: 'systeme');
        $navigation->ajouter('reglages', 'Réglages', 'core.reglages', 'reglages', 95, groupe: 'systeme');

        Blade::directive('fcfa', fn (string $expression): string => '<?php echo e('.Fcfa::class."::format($expression)); ?>");

        View::composer('core::components.layouts.app', function ($view) use ($navigation): void {
            $view->with('navigation', $navigation->elements())
                ->with('navigationGroupes', $navigation->groupes())
                ->with('navigationMobile', $navigation->mobiles());
        });
    }

    /**
     * Alias de middlewares (les middlewares globaux sont dans bootstrap/app.php), autorisations et garde-fous Eloquent.
     */
    private function securiser(): void
    {
        /** @var Router $routeur */
        $routeur = $this->app->make(Router::class);
        $routeur->aliasMiddleware('confirmation', ExigerConfirmationRecente::class);
        $routeur->aliasMiddleware('double-auth', ExigerDoubleAuth::class);
        $routeur->aliasMiddleware('reserve-admin', ReserveAuxAdministrateurs::class);

        Gate::define('administrer', fn ($utilisateur): bool => $utilisateur->estSuperAdmin() && $utilisateur->actif);

        // Hors production : toute requête N+1 ou attribut ignoré lève une exception.
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());
    }
}
