<?php

namespace App\Modules\DeputyPresidingCommissioner\Providers;

use Caffeinated\Modules\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Modules\DeputyPresidingCommissioner\Models\DeputyPresidingCommissioner;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the module services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadTranslationsFrom(module_path('deputy_presiding_commissioner', 'Resources/Lang', 'app'), 'deputy_presiding_commissioner');
        $this->loadViewsFrom(module_path('deputy_presiding_commissioner', 'Resources/Views', 'app'), 'deputy_presiding_commissioner');
        $this->loadMigrationsFrom(module_path('deputy_presiding_commissioner', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('deputy_presiding_commissioner', 'Config', 'app'));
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
        Relation::enforceMorphMap(['deputy_presiding_commissioner' => DeputyPresidingCommissioner::class]);
    }
}
