<?php

namespace App\Modules\ContentAdministrator\Http\Controllers\TourismReport;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\ContentAdministrator\UseCases\Statistics\TableOfTourismReports\TableOfTourismReportsService;

final class TableOfTourismReportsController extends BaseController
{
    protected TableOfTourismReportsService $service;

    public function __construct()
    {
        $this->service = new TableOfTourismReportsService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of tourism reports', compact('table'));
    }
}
