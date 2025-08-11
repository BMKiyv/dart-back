<?php

namespace App\Modules\DeputyPresidingCommissioner\Http\Controllers\Hotel\CategorizationApplication;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\DeputyPresidingCommissioner\Http\Requests\Hotel\CategorizationApplication\GetCategorizationApplicationRequest;
use App\Modules\DeputyPresidingCommissioner\UseCases\Hotel\CategorizationApplications\Operation\CategorizationApplicationService;

final class BaseCategorizationApplicationController extends BaseController
{
    protected CategorizationApplicationService $service;

    public function __construct()
    {
        $this->service = new CategorizationApplicationService;
    }

    public function getCategorizationApplication(GetCategorizationApplicationRequest $request): JsonResponse
    {
        $categorization_application = $this->service->getCategorizationApplication($request->input('uuid'));

        return $this->response('Hotel. Categorization application!', compact('categorization_application'));
    }
}
