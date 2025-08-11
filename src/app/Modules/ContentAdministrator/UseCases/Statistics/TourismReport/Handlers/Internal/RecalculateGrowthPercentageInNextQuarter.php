<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal;

use App\Modules\ContentAdministrator\Models\TourismReportData;
use App\Modules\ContentAdministrator\DTO\QuarterlyReportDTO;
use App\Modules\ContentAdministrator\Models\TourismReport;
use App\Modules\Core\UseCases\CaseHandler;

final class RecalculateGrowthPercentageInNextQuarter implements CaseHandler
{
    private QuarterlyReportDTO $quarterlyReportDTO;

    public function __construct(QuarterlyReportDTO $quarterlyReportDTO)
    {
        $this->quarterlyReportDTO = $quarterlyReportDTO;
    }

    public function handle(): void
    {
        /** @var $nextQuarterlyReport ?TourismReport */
        $nextQuarterlyReport = TourismReport::query()->where('from_date', $this->quarterlyReportDTO->fromDate->addQuarter())->first();

        if($nextQuarterlyReport) {
            $tourismData = $nextQuarterlyReport->data();
            /** @var $report TourismReportData */
            foreach ($tourismData->cursor() as $report) {
                $growthPercentage = (new CalculateGrowthPercentage(
                    $report->getAttribute('type'),
                    $report->getAttribute('from_date'),
                    $report->getAttribute('number_of_tourists'),
                ))->setCountries([$report->getAttribute('country_id')])->handle();

                $report->update([
                    'growth_percentage' => $growthPercentage,
                ]);
            }
        }
    }
}
