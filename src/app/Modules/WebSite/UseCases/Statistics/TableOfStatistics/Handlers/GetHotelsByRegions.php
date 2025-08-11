<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\Hotel\Models\Hotel;
use App\Modules\Core\Models\GEO\State;
use App\Modules\Core\Models\GEO\Settlement;

final class GetHotelsByRegions implements CaseHandler
{
    public function handle(): Collection
    {
      $regions = State::orderBy('katottg', 'ASC')->get();

        $regions->each(function($state) {
            $stateKey = $state->katottg != 'UA80000000000093317' ? 'state_id' : 'settlement_id';

            if($state->katottg === 'UA80000000000093317') {
                $settlement = Settlement::where(['katottg' => $state->katottg])->first();
                $state->id = $settlement->id;
            }

            $state->hotels_total = Hotel::where([$stateKey => $state->id, 'subject_status' => 1])->count();
            $state->star_category_1 = Hotel::where([$stateKey => $state->id, 'star_category' => 1, 'subject_status' => 1])->count();
            $state->star_category_2 = Hotel::where([$stateKey => $state->id, 'star_category' => 2, 'subject_status' => 1])->count();
            $state->star_category_3 = Hotel::where([$stateKey => $state->id, 'star_category' => 3, 'subject_status' => 1])->count();
            $state->star_category_4 = Hotel::where([$stateKey => $state->id, 'star_category' => 4, 'subject_status' => 1])->count();
            $state->star_category_5 = Hotel::where([$stateKey => $state->id, 'star_category' => 5, 'subject_status' => 1])->count();
        });

        $hotelsTotal = Hotel::count();


        return Collection::make(['items' => $regions, 'hotelsTotal' => $hotelsTotal]);
    }
}
