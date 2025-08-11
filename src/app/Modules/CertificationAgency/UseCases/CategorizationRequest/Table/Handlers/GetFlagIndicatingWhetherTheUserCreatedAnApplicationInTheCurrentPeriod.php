<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table\Handlers;

use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\ApplicationSetting;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class GetFlagIndicatingWhetherTheUserCreatedAnApplicationInTheCurrentPeriod implements CaseHandler
{
    public function handle(): bool
    {
        $period = $this->getPeriod(ApplicationSetting::first());

        return CategorizationApplication::query()
            ->where('certification_agency_uuid', Auth::id())
            ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_SUBMITTED)
            ->whereBetween('submitted_at', [$period->start, $period->end])
            ->exists();
    }

    private function getPeriod(ApplicationSetting $reportSetting): CarbonPeriod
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
