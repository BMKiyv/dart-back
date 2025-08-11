<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\Dart;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\UseCases\Dart\TableOfDarts\TableOfDartsService;

final class TableOfDartsController extends BaseController
{
    protected TableOfDartsService $service;

    public function __construct()
    {
        $this->service = new TableOfDartsService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of darts!', compact('table'));
    }
}
