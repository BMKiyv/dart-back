<?php

namespace App\Modules\WebSite\Http\Controllers\Statistics;

use Illuminate\Http\JsonResponse;
use App\Modules\WebSite\DTO\RequestForStatisticsDTO;
use App\Modules\WebSite\DTO\RequestForTaxStatisticsDTO;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\WebSite\Http\Requests\Statistics\GetStatisticsRequest;
use App\Modules\WebSite\Http\Requests\Statistics\GetSavedTourismReportsRequest;
use App\Modules\WebSite\Http\Requests\Statistics\GetTaxStatisticsRequest;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\TableOfStatisticsService;

final class TableOfStatisticsController extends BaseController
{
    protected TableOfStatisticsService $service;

    public function __construct()
    {
        $this->service = new TableOfStatisticsService;
    }

    public function getTable(GetStatisticsRequest $request): JsonResponse
    {
        $statistics = RequestForStatisticsDTO::fromArray($this->convertArrayKeysToCamelCase($request->validated()));
        $table = $this->service->build($statistics);

        return $this->response('Table of statistics', compact('table'));
    }

    public function getSavedTourismReports(GetSavedTourismReportsRequest $request): JsonResponse
    {
        $reports = $this->service->getSavedTourismReports($request->input('type_of_tourism'));

        return $this->response('Tourism reports', compact('reports'));
    }

    public function getHotelsByRegions(): JsonResponse
    {
        $data = $this->service->getHotelsByRegions();

        return $this->response('Hotels reports', compact('data'));
    }

    public function getTourOperatorsByRegions(): JsonResponse
    {
        $data = $this->service->getTourOperatorsByRegions();

        return $this->response('Tour operators reports', compact('data'));
    }

    public function getTaxRevenuesTotalByPrevYear(): JsonResponse
    {
        $data = $this->service->getTaxRevenuesTotalByPrevYear();

        return $this->response('Tax by activity', compact('data'));
    }
    
    public function getTaxRevenuesEqualTable(GetTaxStatisticsRequest $request): JsonResponse
    {
        $props = RequestForTaxStatisticsDTO::fromArray($this->convertArrayKeysToCamelCase($request->validated()));
        $data = $this->service->getTaxRevenuesEqualTable($props);

        return $this->response('Tax by activity table', compact('data'));
    }

    public function getTourismTaxTotalByPrevYear(): JsonResponse
    {
        $data = $this->service->getTourismTaxTotalByPrevYear();

        return $this->response('Tourism tax', compact('data'));
    }

    public function getTourismTaxEqualTable(GetTaxStatisticsRequest $request): JsonResponse
    {
        $props = RequestForTaxStatisticsDTO::fromArray($this->convertArrayKeysToCamelCase($request->validated()));
        $data = $this->service->getTourismTaxEqualTable($props);

        return $this->response('Tourism tax table', compact('data'));
    }

    public function getTaxRevenuesTotal(): JsonResponse
    {
        $data = $this->service->getTaxRevenuesTotal();

        return $this->response('Tax revenues total', compact('data'));
    }

    public function getStatisticTotal(): JsonResponse
    {
        $data = $this->service->getStatisticTotal();

        return $this->response('Statistic pages data', compact('data'));
    }
}
