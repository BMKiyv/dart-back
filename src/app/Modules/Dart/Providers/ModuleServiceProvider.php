<?php

namespace App\Modules\Dart\Providers;

use App\Modules\Dart\Models\Dart;
use Caffeinated\Modules\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the module services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadTranslationsFrom(module_path('dart', 'Resources/Lang', 'app'), 'dart');
        $this->loadViewsFrom(module_path('dart', 'Resources/Views', 'app'), 'dart');
        $this->loadMigrationsFrom(module_path('dart', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('dart', 'Config', 'app'));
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
        Relation::enforceMorphMap(['dart' => Dart::class]);
    }
}
