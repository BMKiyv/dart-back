<?php

namespace App\Modules\Hotel\Providers;

use App\Modules\Hotel\Models\Hotel;
use App\Modules\Hotel\Models\HotelCertificate;
use App\Modules\Hotel\Observers\HotelObserver;
use Caffeinated\Modules\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Modules\Hotel\Observers\CategorizationApplicationObserver;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CriterionValue;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the module services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadTranslationsFrom(module_path('hotel', 'Resources/Lang', 'app'), 'hotel');
        $this->loadViewsFrom(module_path('hotel', 'Resources/Views', 'app'), 'hotel');
        $this->loadMigrationsFrom(module_path('hotel', 'Database/Migrations', 'app'));
        if(!$this->app->configurationIsCached()) {
            $this->loadConfigsFrom(module_path('hotel', 'Config', 'app'));
        }

        $this->bootRole();

        Hotel::observe(HotelObserver::class);
        CategorizationApplication::observe(CategorizationApplicationObserver::class);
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
        Relation::enforceMorphMap(['hotel' => Hotel::class]);
        Relation::enforceMorphMap(['Hotel_certificate' => HotelCertificate::class]);
        Relation::enforceMorphMap(['hotel_criterion_value' => CriterionValue::class]);
        Relation::enforceMorphMap(['hotel_categorization_application' => CategorizationApplication::class]);
    }
}
