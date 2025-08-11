<?php

namespace App\Modules\PresidingCommissioner\Http\Controllers\TourOperator\Report;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\PresidingCommissioner\UseCases\TourOperator\Report\Table\TableOfReportsService;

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
}
