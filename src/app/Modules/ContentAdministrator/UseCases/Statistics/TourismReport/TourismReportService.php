<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport;

use Illuminate\Database\Eloquent\Collection;
use App\Modules\ContentAdministrator\DTO\QuarterlyReportDTO;
use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\GetURLOfTemplate;
use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\GetTourismReports;
use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\UploadQuarterlyReport;
use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\TaxRevenuesReport\UploadTaxRevenuesReport;

final class TourismReportService
{
    public function getTourismReports(string $typeOfTourism): Collection
    {
        return (new GetTourismReports($typeOfTourism))->handle();
    }

    public function uploadQuarterlyReport(QuarterlyReportDTO $statisticsDTO)
    {
        (new UploadQuarterlyReport($statisticsDTO))->handle();
    }

    public function uploadTaxRevenuesReport(QuarterlyReportDTO $statisticsDTO)
    {
        (new UploadTaxRevenuesReport($statisticsDTO))->handle();
    }

    public function getURLOfTemplate(
        string $typeOfTourism,
        int    $year,
        string $quarter
    ): string
    {
        return (new GetURLOfTemplate(
            $typeOfTourism, $year, $quarter
        ))->handle();
    }
}
