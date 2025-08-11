<?php

namespace App\Modules\AccessAdministrator\Providers;

use Caffeinated\Modules\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Modules\AccessAdministrator\Models\AccessAdministrator;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the module services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadTranslationsFrom(module_path('access_administrator', 'Resources/Lang', 'app'), 'access_administrator');
        $this->loadViewsFrom(module_path('access_administrator', 'Resources/Views', 'app'), 'access_administrator');
        $this->loadMigrationsFrom(module_path('access_administrator', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('access_administrator', 'Config', 'app'));
        }

        $this->bootRole();
    }

    /**
     * Register the module services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
    }

    private function bootRole(): void
    {
        Relation::enforceMorphMap(['access_administrator' => AccessAdministrator::class]);
    }
}
