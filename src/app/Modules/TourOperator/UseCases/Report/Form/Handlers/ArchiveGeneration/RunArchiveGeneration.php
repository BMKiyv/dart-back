<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\ArchiveGeneration;

use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\ArchiveGeneration\Handlers\BuildPDF;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\ArchiveGeneration\Handlers\BuildArchive;

final class RunArchiveGeneration
{
    private Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function handle(): void
    {
        (new BuildPDF($this->report))->handle();

        (new BuildArchive($this->report))->handle();
    }
}
