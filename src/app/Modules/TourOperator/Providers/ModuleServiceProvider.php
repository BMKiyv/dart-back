<?php

namespace App\Modules\TourOperator\Providers;

use App\Modules\Registry\Models\Registry;
use Caffeinated\Modules\Support\ServiceProvider;
use App\Modules\TourOperator\Models\TourOperator;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Modules\TourOperator\Observers\ReportObserver;
use App\Modules\Core\Elasticsearch\ElasticsearchObserver;
use App\Modules\TourOperator\Observers\TourOperatorObserver;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\Models\Report\CreatedForm\CriterionValue;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the module services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadTranslationsFrom(module_path('tour_operator', 'Resources/Lang', 'app'), 'tour_operator');
        $this->loadViewsFrom(module_path('tour_operator', 'Resources/Views', 'app'), 'tour_operator');
        $this->loadMigrationsFrom(module_path('tour_operator', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('tour_operator', 'Config', 'app'));
        }

        $this->bootRole();

        Report::observe(ReportObserver::class);
        TourOperator::observe(TourOperatorObserver::class);

        Registry::observe(ElasticsearchObserver::class);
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
        Relation::enforceMorphMap(['tour_operator' => TourOperator::class]);
        Relation::enforceMorphMap(['tour_operator_report' => Report::class]);
        Relation::enforceMorphMap(['tour_operator_criterion_value' => CriterionValue::class]);
    }
}
