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

        $navigation = $this->app->make(Navigation::class);
        $ecrans = [
            ['administration', 'Vue d’ensemble', 'admin.index', 'serveur', 10, 'plateforme'],
            ['admin-connexions', 'Clés et connexions', 'admin.connexions.index', 'cle', 20, 'plateforme'],
            ['admin-coffre', 'Coffre de clés', 'admin.coffre.index', 'cadenas', 30, 'plateforme'],
            ['admin-fonctionnalites', 'Fonctionnalités', 'admin.fonctionnalites.index', 'reglages', 40, 'plateforme'],
            ['admin-utilisateurs', 'Utilisateurs', 'admin.utilisateurs.index', 'utilisateurs', 50, 'plateforme'],
            ['admin-performances', 'Temps de réponse', 'admin.performances.index', 'eclair', 60, 'surveillance'],
            ['admin-logs', 'Journal technique', 'admin.logs.index', 'alerte', 70, 'surveillance'],
            ['admin-journal', 'Journal d’audit', 'admin.journal.index', 'journal', 80, 'surveillance'],
        ];
        foreach ($ecrans as [$cle, $libelle, $route, $icone, $ordre, $groupe]) {
            $navigation->ajouter($cle, $libelle, $route, $icone, $ordre, groupe: $groupe, autorisation: 'administrer', espace: Navigation::ESPACE_ADMINISTRATION);
        }
    }
}
