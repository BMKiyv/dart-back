<?php

namespace App\Modules\TourOperator\Database\Seeders\InitialDependencies;

use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\TourOperator\Models\TourOperatorAvailabilityInformation;

final class AvailabilityInformationSeeders extends BaseSeeder
{
    protected string $moduleTitle = 'tour_operator_availability_information_options';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(TourOperatorAvailabilityInformation::query()->exists()) {
            return;
        }

        foreach ($this->data as $type_of_activity) {
            TourOperatorAvailabilityInformation::create($type_of_activity);
        }
    }
}
