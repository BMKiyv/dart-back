<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\HandlersForSave;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\DTO\Report\Child\CriterionDTO;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

abstract class BaseHandlerForSave implements CaseHandler
{
    protected CriterionDTO $criterionDTO;
    protected Report $report;

    public function __construct(Report $report, CriterionDTO $criterionDTO)
    {
        $this->criterionDTO = $criterionDTO;
        $this->report = $report;
    }

    protected function deletePreviousCriterionIfItExists(): void
    {
        $previousCriterion = $this->report->criteria()
            ->where('criterion_uuid', $this->criterionDTO->uuid)
            ->first();

        if($previousCriterion) {
            $previousCriterion->delete();
        }
    }
}
