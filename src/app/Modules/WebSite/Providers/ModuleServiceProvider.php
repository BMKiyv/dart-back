<?php

namespace App\Modules\WebSite\Providers;

use App\Modules\WebSite\Models\News;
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
        $this->loadTranslationsFrom(module_path('web_site', 'Resources/Lang', 'app'), 'web_site');
        $this->loadViewsFrom(module_path('web_site', 'Resources/Views', 'app'), 'web_site');
        $this->loadMigrationsFrom(module_path('web_site', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('web_site', 'Config', 'app'));
        }

        $this->bootMorphMap();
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

    private function bootMorphMap(): void
    {
        Relation::enforceMorphMap(['news' => News::class]);
    }
}
