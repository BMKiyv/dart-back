<?php

namespace App\Modules\ContentAdministrator\Http\Controllers\News;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\ContentAdministrator\UseCases\News\Table\TableOfNewsService;

final class TableOfNewsController extends BaseController
{
    protected TableOfNewsService $service;

    public function __construct()
    {
        $this->service = new TableOfNewsService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of news.', compact('table'));
    }
}
