<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\AccessAdministrator;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\UseCases\AccessAdministrator\TableOfAccessAdministrators\TableOfAccessAdministratorsService;

final class TableOfAccessAdministratorsController extends BaseController
{
    protected TableOfAccessAdministratorsService $service;

    public function __construct()
    {
        $this->service = new TableOfAccessAdministratorsService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of access-administrators!', compact('table'));
    }
}
