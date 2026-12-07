<?php

namespace Modules\Mobile\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Routing\Router;
use Modules\Core\Support\Navigation;
use Modules\Mobile\Http\Middleware\AuthentifierJetonMobile;
use Modules\Mobile\Models\JetonMobile;
use Nwidart\Modules\Support\ModuleServiceProvider;

/**
 * Application mobile : API v1 par jetons d'appareil et distribution de l'APK.
 */
class MobileServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'Mobile';

    protected string $nameLower = 'mobile';

    /** @var string[] */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    public function boot(): void
    {
        parent::boot();

        $this->app->make(Router::class)->aliasMiddleware('jeton-mobile', AuthentifierJetonMobile::class);
        $this->app->make(Navigation::class)->ajouter('admin-mobile', 'Application mobile', 'mobile.versions.index', 'telephone', 45, groupe: 'plateforme', autorisation: 'administrer', espace: Navigation::ESPACE_ADMINISTRATION);
    }

    protected function configureSchedules(Schedule $schedule): void
    {
        $schedule->call(fn () => JetonMobile::query()->where('expire_at', '<', now())->delete())->daily()->name('mobile.purger-jetons');
    }
}
