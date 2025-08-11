<?php

namespace App\Modules\TourOperator\Database\Seeders\InitialDependencies;

use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\TourOperator\Models\TourOperatorTheQualificationOfSupervisor;

final class HeadQualificationSeeders extends BaseSeeder
{
    protected string $moduleTitle = 'tour_operator_head_qualification_options';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(TourOperatorTheQualificationOfSupervisor::query()->exists()) {
            return;
        }

        foreach ($this->data as $type_of_activity) {
            TourOperatorTheQualificationOfSupervisor::create($type_of_activity);
        }
    }
}
