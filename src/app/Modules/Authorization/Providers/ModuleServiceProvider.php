<?php

namespace App\Modules\Authorization\Providers;

use Caffeinated\Modules\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the module services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadTranslationsFrom(module_path('authorization', 'Resources/Lang', 'app'), 'authorization');
        $this->loadViewsFrom(module_path('authorization', 'Resources/Views', 'app'), 'authorization');
        $this->loadMigrationsFrom(module_path('authorization', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('authorization', 'Config', 'app'));
        }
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
}
