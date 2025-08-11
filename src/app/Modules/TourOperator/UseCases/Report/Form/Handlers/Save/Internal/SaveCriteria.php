<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\DTO\Report\SaveReportDTO;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\HandlersForSave\GetHandlerForSave;

final class SaveCriteria implements CaseHandler
{
    private SaveReportDTO $reportDTO;

    public function __construct(SaveReportDTO $reportDTO) {
        $this->reportDTO = $reportDTO;
    }

    public function handle(): void
    {
        foreach ($this->reportDTO->criterias as $criterion) {
            $handler = (new GetHandlerForSave($criterion->type))->handle();

            (new $handler($this->reportDTO->report, $criterion))->handle();
        }
    }
}
