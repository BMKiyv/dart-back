<?php

namespace App\Modules\Dart\Http\Controllers\Hotel\HistoryVoting;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\Dart\UseCases\Hotel\HistoryVoting\Operation\HistoryVotingService;
use App\Modules\Dart\Http\Requests\Hotel\CategorizationApplication\GetCategorizationApplicationRequest;

final class BaseHistoryVotingController extends BaseController
{
    protected HistoryVotingService $service;

    public function __construct()
    {
        $this->service = new HistoryVotingService;
    }

    public function getCategorizationApplication(GetCategorizationApplicationRequest $request): JsonResponse
    {
        $categorization_application = $this->service->getCategorizationApplication($request->input('uuid'));

        return $this->response('Hotel. Categorization application!', compact('categorization_application'));
    }
}
