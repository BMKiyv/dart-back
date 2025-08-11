<?php

namespace App\Modules\SecretaryOfTheCommission\Http\Controllers\Hotel\CategorizationApplication;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Table\TableOfCategorizationApplicationsService;

final class TableOfCategorizationApplicationsController extends BaseController
{
    protected TableOfCategorizationApplicationsService $service;

    public function __construct()
    {
        $this->service = new TableOfCategorizationApplicationsService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of categorization applications! Requests from hotel.', compact('table'));
    }
}
