<?php

namespace App\Modules\WebSite\Http\Controllers\Registry;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\WebSite\UseCases\Registry\Additional\RegistryService;
use App\Modules\WebSite\Http\Requests\Registry\STD\GetSTDTheHotelRequest;
use App\Modules\WebSite\Http\Requests\Registry\RegisterBaseSearchRequest;
use App\Modules\WebSite\Http\Requests\Registry\STD\GetSTDTheTourOperatorRequest;

final class RegistryController extends BaseController
{
    protected RegistryService $service;

    public function __construct()
    {
        $this->service = new RegistryService;
    }

    public function basicSearch(RegisterBaseSearchRequest $request): JsonResponse
    {
        $result = $this->service->basicSearch($request->input('query'));

        return $this->response('Data from registry. Based on your request', $result);
    }

    public function getSTDTheHotel(GetSTDTheHotelRequest $request): JsonResponse
    {
        $hotel = $this->service->getSTDTheHotel($request->input('uuid'));

        return $this->response('Data of hotel', compact('hotel'));
    }

    public function getSTDTheTourOperator(GetSTDTheTourOperatorRequest $request): JsonResponse
    {
        $tour_operator = $this->service->getTourOperator($request->input('uuid'));

        return $this->response('Data of hotel', compact('tour_operator'));
    }
}
