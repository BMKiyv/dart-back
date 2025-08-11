<?php

namespace App\Modules\TourOperator\Http\Controllers\Report;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\TourOperator\UseCases\Report\Table\TableOfReportsService;

final class TableOfReportsController extends BaseController
{
    protected TableOfReportsService $service;

    public function __construct()
    {
        $this->service = new TableOfReportsService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of reports', compact('table'));
    }

    public function getFlagIndicatingWhetherTheUserHasADraft(): JsonResponse
    {
        $exists_draft = $this->service->getFlagIndicatingWhetherTheUserHasADraft();

        return $this->response('Flag indicating whether the user has a draft', compact('exists_draft'));
    }

    public function getFlagIndicatingWhetherTheUserCreatedAReportInTheCurrentPeriod(): JsonResponse
    {
        $is_exists_report_in_current_period = $this->service->getFlagIndicatingWhetherTheUserCreatedAReportInTheCurrentPeriod();

        return $this->response('Flag indicating whether the user created a report in the current period', compact('is_exists_report_in_current_period'));
    }
}
