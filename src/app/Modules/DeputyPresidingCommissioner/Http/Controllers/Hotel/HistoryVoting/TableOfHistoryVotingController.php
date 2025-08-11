<?php

namespace App\Modules\DeputyPresidingCommissioner\Http\Controllers\Hotel\HistoryVoting;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\DeputyPresidingCommissioner\UseCases\Hotel\HistoryVoting\Table\TableOfHistoryVotingService;

final class TableOfHistoryVotingController extends BaseController
{
    protected TableOfHistoryVotingService $service;

    public function __construct()
    {
        $this->service = new TableOfHistoryVotingService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of history voting for hotel categorization!', compact('table'));
    }
}
