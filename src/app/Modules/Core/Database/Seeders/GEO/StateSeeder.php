<?php

namespace App\Modules\Core\Database\Seeders\GEO;

use Illuminate\Support\Arr;
use Illuminate\Database\Seeder;
use App\Modules\Core\Models\GEO\State;
use Illuminate\Support\Facades\Storage;

final class StateSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(State::query()->exists()) {
            return;
        }

        $rawState = json_decode(Storage::get('initial_data/geo/state.json'), true);

        $progressBar = $this->command->getOutput()->createProgressBar(count($rawState));

        $fillable = (new State)->getFillable();

        $progressBar->start();
        foreach ($rawState as $state) {
            $state = Arr::only($state, $fillable);
            $state['name'] = $state['name']['uk'];
            $state['public_name'] = $state['public_name']['uk'];

            State::create(Arr::only($state, $fillable));

            $progressBar->advance();
        }
        $progressBar->finish();

        $this->command->line('');
    }
}
