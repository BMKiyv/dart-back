<?php

namespace App\Modules\Hotel\Database\Seeders;

use Illuminate\Database\Seeder;

final class RunSeeders extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
//        $this->call(FakeHotelsSeeders::class);
//        $this->call(InitialHotelsSeeder::class);
        $this->call(InitialDataForCategorizationRequestSeeders::class);
        $this->call(CategorizationRelationsWithInternalModelSeeders::class);
        $this->call(ApplicationSettingsSeeders::class);
        $this->call(HotelsSeeder::class);
//        $this->call(FakeCategorizationRequestSeeders::class);
    }
}
