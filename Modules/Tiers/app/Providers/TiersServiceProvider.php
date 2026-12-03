<?php

namespace Modules\Tiers\Providers;

use Modules\Core\Support\Navigation;
use Modules\Core\Support\Outils;
use Modules\Tiers\Outils\RechercherTiers;
use Nwidart\Modules\Support\ModuleServiceProvider;

class TiersServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'Tiers';

    protected string $nameLower = 'tiers';

    /** @var string[] */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    public function boot(): void
    {
        parent::boot();

        $navigation = $this->app->make(Navigation::class);
        $navigation->ajouter('clients', 'Clients', 'tiers.clients', 'clients', 64, groupe: 'relations');
        $navigation->ajouter('fournisseurs', 'Fournisseurs', 'tiers.fournisseurs', 'fournisseurs', 66, groupe: 'relations');

        $this->app->make(Outils::class)->enregistrer(RechercherTiers::class);
    }
}
