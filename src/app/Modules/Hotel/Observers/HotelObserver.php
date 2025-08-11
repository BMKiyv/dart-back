<?php

namespace App\Modules\Hotel\Observers;

use App\Modules\Hotel\Models\Hotel;
use App\Modules\Registry\UseCases\Registry\RegistryService;

final class HotelObserver
{
    public function updated(Hotel $hotel)
    {
        $availableChanges = [
            'name',
            'state_id',
            'settlement_id',
            'code_main',
        ];

        if($hotel->isDirty($availableChanges)) {
            (new RegistryService)->updateSTD($hotel);
        }
    }
}
