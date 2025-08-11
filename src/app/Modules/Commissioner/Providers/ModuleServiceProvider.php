<?php

namespace App\Modules\Commissioner\Providers;

use Caffeinated\Modules\Support\ServiceProvider;
use App\Modules\Commissioner\Models\Commissioner;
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
        $this->loadTranslationsFrom(module_path('commissioner', 'Resources/Lang', 'app'), 'commissioner');
        $this->loadViewsFrom(module_path('commissioner', 'Resources/Views', 'app'), 'commissioner');
        $this->loadMigrationsFrom(module_path('commissioner', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('commissioner', 'Config', 'app'));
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
        Relation::enforceMorphMap(['commissioner' => Commissioner::class]);
    }
}
