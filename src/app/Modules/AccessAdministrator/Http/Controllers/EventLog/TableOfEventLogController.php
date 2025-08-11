<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\EventLog;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\UseCases\EventLog\TableOfEventLog\TableOfEventLogService;

final class TableOfEventLogController extends BaseController
{
    protected TableOfEventLogService $service;

    public function __construct()
    {
        $this->service = new TableOfEventLogService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of event log!', compact('table'));
    }

    public function getAllActionsForBuildingSelectFilter(): JsonResponse
    {
        $options = $this->service->getAllActionsForBuildingSelectFilter();

        return $this->response('Actions for building select filter!', compact('options'));
    }
}
