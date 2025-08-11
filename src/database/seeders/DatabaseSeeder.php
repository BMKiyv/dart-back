<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Core\Database\Seeders\CoreSeeder;
use App\Modules\Hotel\Database\Seeders\FakeCategorizationRequestSeeders;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(CoreSeeder::class);
    }
}
