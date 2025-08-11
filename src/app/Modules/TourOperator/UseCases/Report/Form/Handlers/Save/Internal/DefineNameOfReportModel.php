<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\DTO\Report\SaveReportDTO;
use App\Modules\TourOperator\Models\Report\ReportSetting;

/**
 * TODO. Build full logic for definition name.
 */
final class DefineNameOfReportModel implements CaseHandler
{
    private SaveReportDTO $reportDTO;

    public function __construct(SaveReportDTO $reportDTO) {
        $this->reportDTO = $reportDTO;
    }

    public function handle(): string
    {
        return ReportSetting::first()->getAttributeValue('name_of_report');
    }
}
