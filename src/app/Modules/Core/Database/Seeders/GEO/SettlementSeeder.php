<?php

namespace App\Modules\Core\Database\Seeders\GEO;

use Illuminate\Support\Arr;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Modules\Core\Models\GEO\Settlement;

final class SettlementSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(Settlement::query()->exists()) {
            return;
        }

        $rawSettlement = json_decode(Storage::get('initial_data/geo/settlement.json'), true);

        $progressBar = $this->command->getOutput()->createProgressBar(count($rawSettlement));

        $fillable = (new Settlement)->getFillable();

        $progressBar->start();
        foreach ($rawSettlement as $settlement) {
            $settlement = Arr::only($settlement, $fillable);
            $settlement['name'] = $settlement['name']['uk'];
            $settlement['public_name'] = $settlement['public_name']['uk'];

            Settlement::create(Arr::only($settlement, $fillable));

            $progressBar->advance();
        }
        $progressBar->finish();

        $this->command->line('');
    }
}
