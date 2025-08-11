<?php

namespace App\Modules\Hotel\Http\Controllers\Categorization;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\Hotel\UseCases\CategorizationRequest\Table\TableOfCategorizationApplicationService;

final class TableOfCategorizationApplicationController extends BaseController
{
    protected TableOfCategorizationApplicationService $service;

    public function __construct()
    {
        $this->service = new TableOfCategorizationApplicationService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of categorization applications', compact('table'));
    }

    public function getFlagIndicatingWhetherTheUserHasADraft(): JsonResponse
    {
        $exists_draft = $this->service->getFlagIndicatingWhetherTheUserHasADraft();

        return $this->response('Flag indicating whether the user has a draft', compact('exists_draft'));
    }

    public function getFlagIndicatingWhetherTheUserCreatedAnApplicationInTheCurrentPeriod(): JsonResponse
    {
        $is_created_application_in_current_period = $this->service->getFlagIndicatingWhetherTheUserCreatedAnApplicationInTheCurrentPeriod();

        return $this->response('Flag indicating whether the user created an application in the current period', compact('is_created_application_in_current_period'));
    }
}
