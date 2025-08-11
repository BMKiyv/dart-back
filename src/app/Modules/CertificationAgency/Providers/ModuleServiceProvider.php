<?php

namespace App\Modules\CertificationAgency\Providers;

use Caffeinated\Modules\Support\ServiceProvider;
use App\Modules\CertificationAgency\Models\CertificationAgency;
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
        $this->loadTranslationsFrom(module_path('certification_agency', 'Resources/Lang', 'app'), 'dart');
        $this->loadViewsFrom(module_path('certification_agency', 'Resources/Views', 'app'), 'dart');
        $this->loadMigrationsFrom(module_path('certification_agency', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('certification_agency', 'Config', 'app'));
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
        Relation::enforceMorphMap(['certification_agency' => CertificationAgency::class]);
    }
}
