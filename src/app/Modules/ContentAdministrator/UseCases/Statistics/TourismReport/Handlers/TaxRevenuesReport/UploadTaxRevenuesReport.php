<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\TaxRevenuesReport;

use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal\UploadTheTaxRevenuesReportInDB;
use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal\PrepareDatePeriod;
use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal\ReadTaxRevenuesReportData;
use App\Modules\ContentAdministrator\DTO\QuarterlyReportDTO;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Support\Facades\DB;

final class UploadTaxRevenuesReport implements CaseHandler
{
    private QuarterlyReportDTO $quarterlyReportDTO;

    public function __construct(QuarterlyReportDTO $quarterlyReportDTO)
    {
        $this->quarterlyReportDTO = $quarterlyReportDTO;
    }

    public function handle(): void
    {
        $this->quarterlyReportDTO = (new PrepareDatePeriod($this->quarterlyReportDTO))->handle();

        $this->quarterlyReportDTO->rawReportData = (new ReadTaxRevenuesReportData($this->quarterlyReportDTO->tourismReport))->handle();

        DB::transaction(function () {
            (new UploadTheTaxRevenuesReportInDB($this->quarterlyReportDTO))->handle();
        });
    }
}
