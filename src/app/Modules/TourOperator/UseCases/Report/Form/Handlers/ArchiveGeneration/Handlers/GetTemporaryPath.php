<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\ArchiveGeneration\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class GetTemporaryPath implements CaseHandler
{
    private Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function handle(): string
    {
        return sys_get_temp_dir() . '/' . uniqid($this->report->getKey() . '.') . '.tour_operator_report';
    }
}
