<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\Hotel;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\UseCases\Hotel\TableOfHotels\TableOfHotelsService;

final class TableOfHotelsController extends BaseController
{
    protected TableOfHotelsService $service;

    public function __construct()
    {
        $this->service = new TableOfHotelsService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of hotels!', compact('table'));
    }
}
