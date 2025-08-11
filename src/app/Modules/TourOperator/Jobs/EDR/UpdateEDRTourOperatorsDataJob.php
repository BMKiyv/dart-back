<?php

namespace App\Modules\TourOperator\Jobs\EDR;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\TourOperator\Models\TourOperator;

class UpdateEDRTourOperatorsDataJob extends BaseJob
{
    public function handle(): void
    {
        TourOperator::chunk(100, function ($tourOperators) {
            foreach ($tourOperators as $tourOperator) {
                UpdateEDRTourOperatorDataJob::dispatch($tourOperator)->onQueue('edr');
            }
        });
    }
}