<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers;

use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal\RecalculateGrowthPercentageInNextQuarter;
use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal\UploadTheTouristReportInDB;
use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal\PrepareDatePeriod;
use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal\ReadReportData;
use App\Modules\ContentAdministrator\DTO\QuarterlyReportDTO;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Support\Facades\DB;

final class UploadQuarterlyReport implements CaseHandler
{
    private QuarterlyReportDTO $quarterlyReportDTO;

    public function __construct(QuarterlyReportDTO $quarterlyReportDTO)
    {
        $this->quarterlyReportDTO = $quarterlyReportDTO;
    }

    public function handle(): void
    {
        $this->quarterlyReportDTO = (new PrepareDatePeriod($this->quarterlyReportDTO))->handle();

        $this->quarterlyReportDTO->rawReportData = (new ReadReportData($this->quarterlyReportDTO->tourismReport))->handle();

        DB::transaction(function () {
            (new UploadTheTouristReportInDB($this->quarterlyReportDTO))->handle();

            (new RecalculateGrowthPercentageInNextQuarter($this->quarterlyReportDTO))->handle();
        });
    }
}
