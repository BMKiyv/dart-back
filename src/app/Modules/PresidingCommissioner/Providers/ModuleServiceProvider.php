<?php

namespace App\Modules\PresidingCommissioner\Providers;

use Caffeinated\Modules\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Modules\PresidingCommissioner\Models\PresidingCommissioner;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the module services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadTranslationsFrom(module_path('presiding_commissioner', 'Resources/Lang', 'app'), 'presiding_commissioner');
        $this->loadViewsFrom(module_path('presiding_commissioner', 'Resources/Views', 'app'), 'presiding_commissioner');
        $this->loadMigrationsFrom(module_path('presiding_commissioner', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('presiding_commissioner', 'Config', 'app'));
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
        Relation::enforceMorphMap(['presiding_commissioner' => PresidingCommissioner::class]);
    }
}
