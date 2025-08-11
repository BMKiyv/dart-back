<?php

namespace App\Modules\ContentAdministrator\Http\Controllers\ResearchFile;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\ContentAdministrator\UseCases\ResearchFile\Table\TableOfResearchFileService;

final class TableOfResearchFileController extends BaseController
{
    protected TableOfResearchFileService $service;

    public function __construct()
    {
        $this->service = new TableOfResearchFileService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of research files.', compact('table'));
    }
}
