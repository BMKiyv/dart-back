<?php

namespace App\Modules\Core\Database\Seeders\GEO;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Modules\Core\Models\GEO\Continent;

final class ContinentSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(Continent::query()->exists()) {
            return;
        }

        $rawContinents = json_decode(Storage::get('initial_data/geo/continent.json'), true);

        foreach ($rawContinents as $continent) {
            Continent::create($continent);
        }
    }
}
