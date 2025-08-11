<?php

namespace App\Modules\WebSite\Http\Controllers\Registry;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\TableOfRegistryService;

final class TableTheRegistryController extends BaseController
{
    protected TableOfRegistryService $service;

    public function __construct()
    {
        $this->service = new TableOfRegistryService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of registry', compact('table'));
    }
}
