<?php

namespace App\Modules\DeputyPresidingCommissioner\Http\Controllers\Hotel\Voting;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\DeputyPresidingCommissioner\UseCases\Hotel\Voting\Table\TableOfVotingService;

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

        return $this->response('Table of voting for hotel categorization!', compact('table'));
    }
}
