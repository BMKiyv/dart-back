<?php

namespace App\Modules\CertificationAgency\Http\Controllers\Categorization;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table\TableOfHotelCategorizationApplicationService;

use Illuminate\Http\Request;
use App\Modules\Hotel\Models\Hotel;

final class TableOfHotelCategorizationApplicationController extends BaseController
{
    protected TableOfHotelCategorizationApplicationService $service;

    public function __construct()
    {
        $this->service = new TableOfHotelCategorizationApplicationService;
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

    public function search(Request $request): JsonResponse
    {
        $hotels = $this->service->searchHotels($request->q);

        return $this->response('Hotels', compact('hotels'));
    }
}
