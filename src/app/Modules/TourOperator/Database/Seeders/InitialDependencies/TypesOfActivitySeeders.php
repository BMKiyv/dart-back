<?php

namespace App\Modules\TourOperator\Database\Seeders\InitialDependencies;

use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\TourOperator\Models\TourOperatorTheTypeOfActivity;

final class TypesOfActivitySeeders extends BaseSeeder
{
    protected string $moduleTitle = 'tour_operator_tourist_activity_options';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(TourOperatorTheTypeOfActivity::query()->exists()) {
            return;
        }

        foreach ($this->data as $type_of_activity) {
            TourOperatorTheTypeOfActivity::create($type_of_activity);
        }
    }
}
