<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal;

use App\Modules\ContentAdministrator\DTO\QuarterlyReportDTO;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;

final class PrepareDatePeriod implements CaseHandler
{
    private QuarterlyReportDTO $quarterlyReportDTO;

    public function __construct(QuarterlyReportDTO $quarterlyReportDTO)
    {
        $this->quarterlyReportDTO = $quarterlyReportDTO;
    }

    public function handle(): QuarterlyReportDTO
    {
        $startDate = Carbon::now()->setYear($this->quarterlyReportDTO->year);
        $endDate = Carbon::now()->setYear($this->quarterlyReportDTO->year);

        $periods = [
            'first_quarter' => CarbonPeriod::between(
                $startDate->month(1)->startOfQuarter(),
                $endDate->month(1)->endOfQuarter(),
            ),
            'second_quarter' => CarbonPeriod::between(
                $startDate->month(4)->startOfQuarter(),
                $endDate->month(4)->endOfQuarter(),
            ),
            'third_quarter' => CarbonPeriod::between(
                $startDate->month(7)->startOfQuarter(),
                $endDate->month(7)->endOfQuarter(),
            ),
            'fourth_quarter' => CarbonPeriod::between(
                $startDate->month(10)->startOfQuarter(),
                $endDate->month(10)->endOfQuarter(),
            ),
        ];

        $this->quarterlyReportDTO->fromDate = $periods[$this->quarterlyReportDTO->quarter]->start;
        $this->quarterlyReportDTO->toDate = $periods[$this->quarterlyReportDTO->quarter]->end;

        return $this->quarterlyReportDTO;
    }

    public static function getFirstMonthBasedOnQuarter(string $quarter): int
    {
        $data = [
            'first_quarter' => 1,
            'second_quarter' => 4,
            'third_quarter' => 7,
            'fourth_quarter' => 10
        ];

        return $data[$quarter];
    }

}
