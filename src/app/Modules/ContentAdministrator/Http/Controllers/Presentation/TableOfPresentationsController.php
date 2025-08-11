<?php

namespace App\Modules\ContentAdministrator\Http\Controllers\Presentation;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\ContentAdministrator\UseCases\Presentation\Table\TableOfPresentationsService;

final class TableOfPresentationsController extends BaseController
{
    protected TableOfPresentationsService $service;

    public function __construct()
    {
        $this->service = new TableOfPresentationsService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of presentations.', compact('table'));
    }
}
