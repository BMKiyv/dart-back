<?php

namespace App\Modules\WebSite\Database\Seeders;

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
        $this->call(NewsSeeder::class);
    }
}
