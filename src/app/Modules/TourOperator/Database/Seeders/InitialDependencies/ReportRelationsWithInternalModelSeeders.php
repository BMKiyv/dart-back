<?php

namespace App\Modules\TourOperator\Database\Seeders\InitialDependencies;

use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\TourOperator\Models\Report\ReportRelationWithInternalModel;

final class ReportRelationsWithInternalModelSeeders  extends BaseSeeder
{
    protected string $moduleTitle = 'tour_operator_report_criteria_relations_with_internal_model';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (ReportRelationWithInternalModel::query()->where('uuid', $this->data[0]['uuid'])->exists()) {
            return;
        }

        foreach ($this->data as $relation) {
            ReportRelationWithInternalModel::create($relation);
        }
    }
}
