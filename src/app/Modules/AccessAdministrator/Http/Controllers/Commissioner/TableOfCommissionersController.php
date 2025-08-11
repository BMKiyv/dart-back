<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\Commissioner;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\UseCases\Commissioner\TableOfCommissioners\TableOfCommissionersService;

final class TableOfCommissionersController extends BaseController
{
    protected TableOfCommissionersService $service;

    public function __construct()
    {
        $this->service = new TableOfCommissionersService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of commissioners!', compact('table'));
    }
}
