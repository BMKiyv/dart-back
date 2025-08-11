<?php

namespace App\Modules\WebSite\Http\Controllers\ResearchFile;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\WebSite\UseCases\ResearchFile\Table\TableOfResearchFileService;

final class ResearchFileController extends BaseController
{
    protected TableOfResearchFileService $service;

    public function __construct()
    {
        $this->service = new TableOfResearchFileService;
    }

    public function getAll(): JsonResponse
    {
        $researchFiles = $this->service->build();

        return $this->response('Table of research_files!', compact('researchFiles'));
    }
}
