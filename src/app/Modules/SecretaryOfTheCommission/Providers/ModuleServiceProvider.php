<?php

namespace App\Modules\SecretaryOfTheCommission\Providers;

use Caffeinated\Modules\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Modules\SecretaryOfTheCommission\Models\SecretaryOfTheCommission;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the module services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadTranslationsFrom(module_path('secretary_of_the_commission', 'Resources/Lang', 'app'), 'secretary_of_the_commission');
        $this->loadViewsFrom(module_path('secretary_of_the_commission', 'Resources/Views', 'app'), 'secretary_of_the_commission');
        $this->loadMigrationsFrom(module_path('secretary_of_the_commission', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('secretary_of_the_commission', 'Config', 'app'));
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
        Relation::enforceMorphMap(['secretary_of_the_commission' => SecretaryOfTheCommission::class]);
    }
}
