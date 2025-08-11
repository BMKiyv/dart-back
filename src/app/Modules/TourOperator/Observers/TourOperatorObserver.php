<?php

namespace App\Modules\TourOperator\Observers;

use App\Modules\TourOperator\Models\TourOperator;
use App\Modules\Registry\UseCases\Registry\RegistryService;

final class TourOperatorObserver
{
    public function updated(TourOperator $tourOperator)
    {
        $availableChanges = [
            'name_of_insurance',
            'state_id',
            'settlement_id',
            'code_main',
        ];

        if($tourOperator->isDirty($availableChanges)) {
            (new RegistryService)->updateSTD($tourOperator);
        }
    }
}
