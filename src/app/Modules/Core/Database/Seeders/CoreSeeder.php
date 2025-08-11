<?php

namespace App\Modules\Core\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Core\Database\Seeders\GEO\ContinentSeeder;
use App\Modules\Core\Database\Seeders\GEO\CountrySeeder;
use App\Modules\Core\Database\Seeders\GEO\StateSeeder;
use App\Modules\Core\Database\Seeders\GEO\DistrictSeeder;
use App\Modules\Core\Database\Seeders\GEO\SettlementSeeder;
use App\Modules\Hotel\Database\Seeders\RunSeeders as HotelModule;
use App\Modules\Authorization\Database\Seeders\RunSeeders as AuthorizationModule;
use App\Modules\WebSite\Database\Seeders\RunSeeders as WebSiteModule;
use App\Modules\TourOperator\Database\Seeders\RunSeeders as TourOperatorModule;

final class CoreSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(ContinentSeeder::class);
        $this->call(CountrySeeder::class);
        $this->call(StateSeeder::class);
        $this->call(DistrictSeeder::class);
        $this->call(SettlementSeeder::class);
        $this->call(AuthorizationModule::class);
        $this->call(HotelModule::class);
        $this->call(WebSiteModule::class);
        $this->call(TourOperatorModule::class);
    }
}
