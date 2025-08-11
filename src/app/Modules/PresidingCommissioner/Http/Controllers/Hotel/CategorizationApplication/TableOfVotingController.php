<?php

namespace App\Modules\PresidingCommissioner\Http\Controllers\Hotel\CategorizationApplication;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\PresidingCommissioner\UseCases\Hotel\CategorizationApplications\Table\TableOfVotingService;

final class TableOfVotingController extends BaseController
{
    protected TableOfVotingService $service;

    public function __construct()
    {
        $this->service = new TableOfVotingService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of voting!', compact('table'));
    }
}
