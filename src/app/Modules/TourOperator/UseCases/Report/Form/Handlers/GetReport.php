<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\Presenters\Report\StructureForRenderingForm\ReportPresenter;

final class GetReport implements CaseHandler
{
    private string $reportUuid;

    public function __construct(string $reportUuid)
    {
        $this->reportUuid = $reportUuid;
    }

    public function handle(): Report
    {
        return
            (new Report)->setPresenterClass(ReportPresenter::class)
                ->where('uuid', $this->reportUuid)
                ->first();
    }
}
