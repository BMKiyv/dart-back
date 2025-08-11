<?php

namespace App\Modules\Core\Database\Seeders\GEO;

use Illuminate\Support\Arr;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Modules\Core\Models\GEO\Country;

final class CountrySeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(Country::query()->exists()) {
            return;
        }

        $rawCountries = json_decode(Storage::get('initial_data/geo/country.json'), true);

        foreach ($rawCountries as $country) {
            Country::create(Arr::only($country, ['name', 'continent_id', 'map_id']));
        }
    }
}
