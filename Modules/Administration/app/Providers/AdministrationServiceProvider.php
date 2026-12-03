<?php

namespace Modules\Administration\Providers;

use Modules\Administration\Services\Coffre;
use Modules\Administration\Services\Connexions;
use Modules\Core\Support\Navigation;
use Nwidart\Modules\Support\ModuleServiceProvider;

class AdministrationServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'Administration';

    protected string $nameLower = 'administration';

    /** @var string[] */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    public function register(): void
    {
        parent::register();

        $this->app->singleton(Connexions::class);
        $this->app->singleton(Coffre::class);
    }

    public function boot(): void
    {
        parent::boot();

        $this->app->make(Connexions::class)->appliquer();

        $this->app->make(Navigation::class)->ajouter('administration', 'Administration', 'admin.index', 'serveur', 99, groupe: 'systeme', autorisation: 'administrer');
    }
}
