<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\ContentAdministrator;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\UseCases\ContentAdministrator\TableOfContentAdministrators\TableOfContentAdministratorsService;

final class TableOfContentAdministratorsController extends BaseController
{
    protected TableOfContentAdministratorsService $service;

    public function __construct()
    {
        $this->service = new TableOfContentAdministratorsService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of content-administrators!', compact('table'));
    }
}
