<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\DeputyPresidingCommissioner;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\TableOfDeputyPresidingCommissioners\TableOfDeputyPresidingCommissionersService;

final class TableOfDeputyPresidingCommissionersController extends BaseController
{
    protected TableOfDeputyPresidingCommissionersService $service;

    public function __construct()
    {
        $this->service = new TableOfDeputyPresidingCommissionersService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of the deputy presiding commissioners!', compact('table'));
    }
}
