<?php

namespace App\Modules\WebSite\Http\Controllers\Presentation;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\WebSite\UseCases\Presentation\Table\TableOfPresentationsService;

final class PresentationController extends BaseController
{
    protected TableOfPresentationsService $service;

    public function __construct()
    {
        $this->service = new TableOfPresentationsService;
    }

    public function getAllPresentations(): JsonResponse
    {
        $presentations = $this->service->build();

        return $this->response('Table of presentations!', compact('presentations'));
    }
}
