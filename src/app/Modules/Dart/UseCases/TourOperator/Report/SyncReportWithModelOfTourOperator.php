<?php

namespace App\Modules\Dart\UseCases\TourOperator\Report;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\Models\Report\ReportRelationWithInternalModel;

final class SyncReportWithModelOfTourOperator implements CaseHandler
{
    private Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function handle(): void
    {
        /** @var $relations  ReportRelationWithInternalModel[] */
        $relations = ReportRelationWithInternalModel::get();

        $newData = [];
        foreach ($relations as $relation) {
            $newData[$relation->getAttribute('column_name_from_tour_operator_model')] = $this->getValueOfCriterion($relation->getAttribute('criteria_uuid'));
        }

        $this->report->tourOperator->update($newData);
    }

    private function getValueOfCriterion(string $criterionUUID)
    {
        return $this->report->criteria()->where('criterion_uuid', $criterionUUID)->value('value');
    }
}
