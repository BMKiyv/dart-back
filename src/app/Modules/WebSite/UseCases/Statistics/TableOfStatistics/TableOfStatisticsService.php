<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics;

use Illuminate\Database\Eloquent\Collection;
use App\Modules\WebSite\DTO\RequestForStatisticsDTO;
use App\Modules\WebSite\DTO\RequestForTaxStatisticsDTO;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\BuildTable;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\GetSavedTourismReports;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\GetHotelsByRegions;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\GetTourOperatorsByRegions;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\TaxRevenuesEqualTable;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\TaxRevenuesTotalByPrevYear;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\TourismTaxTotalByPrevYear;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\TourismTaxEqualTable;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\TaxRevenuesTotal;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\StatisticTotal;

final class TableOfStatisticsService
{
    public function build(RequestForStatisticsDTO $requestForStatisticsDTO): array
    {
        return (new BuildTable($requestForStatisticsDTO))->handle();
    }

    public function getSavedTourismReports(string $typeOfTourism): Collection
    {
        return (new GetSavedTourismReports($typeOfTourism))->handle();
    }

    public function getHotelsByRegions(): Collection
    {
        return (new GetHotelsByRegions())->handle();
    }

    public function getTourOperatorsByRegions(): Collection
    {
        return (new GetTourOperatorsByRegions())->handle();
    }

    public function getTaxRevenuesTotalByPrevYear()
    {
        return (new TaxRevenuesTotalByPrevYear())->handle();
    }
    
    public function getTaxRevenuesEqualTable(RequestForTaxStatisticsDTO $requestForTaxStatisticsDTO): object
    {
        return (new TaxRevenuesEqualTable($requestForTaxStatisticsDTO))->handle();
    }

    public function getTourismTaxTotalByPrevYear()
    {
        return (new TourismTaxTotalByPrevYear())->handle();
    }

    public function getTourismTaxEqualTable(RequestForTaxStatisticsDTO $requestForTaxStatisticsDTO): object
    {
        return (new TourismTaxEqualTable($requestForTaxStatisticsDTO))->handle();
    }

    public function getTaxRevenuesTotal(): object
    {
        return (new TaxRevenuesTotal())->handle();
    }

    public function getStatisticTotal(): object
    {
        return (new StatisticTotal())->handle();
    }
}
