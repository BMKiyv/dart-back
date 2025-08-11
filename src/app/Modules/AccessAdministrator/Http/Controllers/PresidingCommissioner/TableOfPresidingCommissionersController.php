<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\PresidingCommissioner;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\UseCases\PresidingCommissioner\TableOfPresidingCommissioners\TableOfPresidingCommissionersService;

final class TableOfPresidingCommissionersController extends BaseController
{
    protected TableOfPresidingCommissionersService $service;

    public function __construct()
    {
        $this->service = new TableOfPresidingCommissionersService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of presiding commissioners!', compact('table'));
    }
}
