<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Edit;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\DTO\Report\EditReportDTO;

final class DeleteCriteria implements CaseHandler
{
    private EditReportDTO $reportDTO;

    public function __construct(EditReportDTO $reportDTO)
    {
        $this->reportDTO = $reportDTO;
    }

    public function handle(): void
    {
        $criteria = $this->reportDTO->report->criteria()->whereIn('uuid', $this->reportDTO->deleteCriterias);

        foreach ($criteria->cursor() as $criteria) {
            $criteria->delete();
        }
    }
}
