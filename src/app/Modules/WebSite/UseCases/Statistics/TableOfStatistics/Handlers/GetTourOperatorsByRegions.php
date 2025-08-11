<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\TourOperator\Models\TourOperator;
use App\Modules\Core\Models\GEO\State;
use App\Modules\Core\Models\GEO\Settlement;

final class GetTourOperatorsByRegions implements CaseHandler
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

            $state->tour_operators_total = TourOperator::where([
                $stateKey => $state->id,
                ['financial_support_guarantee_expiry_date', '>=', date('Y-m-d')],
            ])->count();
        });

        $tourOperatorsTotal = TourOperator::where([['financial_support_guarantee_expiry_date', '>=', date('Y-m-d')]])->count();

        return Collection::make(['items' => $regions, 'tourOperatorsTotal' => $tourOperatorsTotal]);
    }
}
