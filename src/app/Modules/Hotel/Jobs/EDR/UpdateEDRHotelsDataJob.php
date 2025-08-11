<?php

namespace App\Modules\Hotel\Jobs\EDR;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\Hotel\Models\Hotel;

class UpdateEDRHotelsDataJob extends BaseJob
{
    public function handle(): void
    {
        Hotel::chunk(100, function ($tourOperators) {
            foreach ($tourOperators as $tourOperator) {
                UpdateEDRHotelDataJob::dispatch($tourOperator)->onQueue('edr');
            }
        });
    }
}