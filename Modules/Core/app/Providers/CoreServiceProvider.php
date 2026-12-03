<?php

namespace Modules\Core\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Modules\Core\Console\CreerProprietaire;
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

        $navigation = $this->app->make(Navigation::class);
        $navigation->ajouter('aujourdhui', "Aujourd'hui", 'core.aujourdhui', 'soleil', 10, true, groupe: 'pilotage');
        $navigation->ajouter('reglages', 'Réglages', 'core.reglages', 'reglages', 95, groupe: 'systeme');

        Blade::directive('fcfa', fn (string $expression): string => '<?php echo e('.Fcfa::class."::format($expression)); ?>");

        View::composer('core::components.layouts.app', function ($view) use ($navigation): void {
            $view->with('navigation', $navigation->elements())
                ->with('navigationGroupes', $navigation->groupes())
                ->with('navigationMobile', $navigation->mobiles());
        });
    }
}
