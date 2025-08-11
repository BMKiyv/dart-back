<?php

namespace App\Modules\Core\Database\Seeders\GEO;

use Illuminate\Support\Arr;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Modules\Core\Models\GEO\District;

final class DistrictSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(District::query()->exists()) {
            return;
        }

        $rawDistrict = json_decode(Storage::get('initial_data/geo/district.json'), true);

        $progressBar = $this->command->getOutput()->createProgressBar(count($rawDistrict));

        $fillable = (new District)->getFillable();

        $progressBar->start();
        foreach ($rawDistrict as $district) {
            $district = Arr::only($district, $fillable);
            $district['name'] = $district['name']['uk'];
            $district['public_name'] = $district['public_name']['uk'];

            District::create(Arr::only($district, $fillable));
            $progressBar->advance();
        }
        $progressBar->finish();

        $this->command->line('');
    }
}
