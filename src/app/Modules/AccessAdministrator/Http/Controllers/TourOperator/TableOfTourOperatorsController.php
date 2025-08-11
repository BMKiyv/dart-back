<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\TourOperator;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\UseCases\TourOperator\TableOfTourOperators\TableOfTourOperatorsService;

final class TableOfTourOperatorsController extends BaseController
{
    protected TableOfTourOperatorsService $service;

    public function __construct()
    {
        $this->service = new TableOfTourOperatorsService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of tour-operators!', compact('table'));
    }
}
