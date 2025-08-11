<?php

namespace App\Modules\ContentAdministrator\Providers;

use Caffeinated\Modules\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Modules\ContentAdministrator\Models\Presentation;
use App\Modules\ContentAdministrator\Models\TourismReport;
use App\Modules\ContentAdministrator\Models\ResearchFile;
use App\Modules\ContentAdministrator\Models\ContentAdministrator;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the module services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadTranslationsFrom(module_path('content_administrator', 'Resources/Lang', 'app'), 'content_administrator');
        $this->loadViewsFrom(module_path('content_administrator', 'Resources/Views', 'app'), 'content_administrator');
        $this->loadMigrationsFrom(module_path('content_administrator', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('content_administrator', 'Config', 'app'));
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
        Relation::enforceMorphMap(['content_administrator' => ContentAdministrator::class]);
        Relation::enforceMorphMap(['tourism_report' => TourismReport::class]);
        Relation::enforceMorphMap(['presentation' => Presentation::class]);
        Relation::enforceMorphMap(['research_file' => ResearchFile::class]);
    }
}
