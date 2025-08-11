<?php

namespace App\Modules\TourOperator\UseCases\Report\Table\Handlers;

use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\Report\ReportSetting;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class GetFlagIndicatingWhetherTheUserCreatedAReportInTheCurrentPeriod implements CaseHandler
{
    public function handle(): bool
    {
        $period = $this->getPeriod(ReportSetting::first());

        return Report::query()
            ->where('user_uuid', Auth::id())
            ->where('filing_status', Report::FILING_STATUS_THE_SUBMITTED)
            ->whereBetween('signed_at', [$period->start, $period->end])
            ->exists();
    }

    private function getPeriod(ReportSetting $reportSetting): CarbonPeriod
    {
        $startDate = Date::now();
        $endDate = Date::now();

        $periods = [
            'year' => CarbonPeriod::between(
                $startDate->startOfYear(),
                $endDate->endOfYear()
            ),
            'quarter' => CarbonPeriod::between(
                $startDate->startOfQuarter(),
                $endDate->endOfQuarter()
            ),
            'month' => CarbonPeriod::between(
                $startDate->startOfMonth(),
                $endDate->endOfMonth()
            ),
            'week' => CarbonPeriod::between(
                $startDate->startOfWeek(),
                $endDate->endOfWeek()
            ),
            'day' => CarbonPeriod::between(
                $startDate->startOfDay(),
                $endDate->endOfDay()
            ),
        ];

        return $periods[$reportSetting->getAttributeValue('period')];
    }
}
