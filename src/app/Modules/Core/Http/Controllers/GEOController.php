<?php

namespace App\Modules\Core\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\UseCases\GEO\GEOService;
use App\Modules\Core\Http\Requests\GEO\GetCountriesRequest;
use App\Modules\Core\Http\Requests\GEO\GetDistrictsRequest;
use App\Modules\Core\Http\Requests\GEO\GetSettlementsRequest;

final class GEOController extends BaseController
{
    private GEOService $service;

    public function __construct()
    {
        $this->service = new GEOService;
    }

    public function getContinents(): JsonResponse
    {
        $continents = $this->service->getContinents();

        return $this->response('Continents', compact('continents'));
    }

    public function getCountries(GetCountriesRequest $request): JsonResponse
    {
        $countries = $this->service->getCountries($request->input('continents', []));

        return $this->response('Countries', compact('countries'));
    }

    public function getStates(): JsonResponse
    {
        $states = $this->service->getStates();

        return $this->response('States', compact('states'));
    }

    public function getDistricts(GetDistrictsRequest $request): JsonResponse
    {
        $districts = $this->service->getDistricts($request->input('state_id'));

        return $this->response('Districts', compact('districts'));
    }

    public function getSettlements(GetSettlementsRequest $request): JsonResponse
    {
        $settlements = $this->service->getSettlements($request->input('district_id'));

        return $this->response('Settlements', compact('settlements'));
    }
}
