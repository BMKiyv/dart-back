<?php

namespace App\Modules\TourOperator\Jobs;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\ArchiveGeneration\RunArchiveGeneration;

final class CreateAnArchiveOfTheSubmittedReportJob extends BaseJob
{
    private Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function handle(): void
    {
        (new RunArchiveGeneration($this->report))->handle();
    }
}
