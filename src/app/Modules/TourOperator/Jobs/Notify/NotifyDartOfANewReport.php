<?php

namespace App\Modules\TourOperator\Jobs\Notify;

use App\Modules\Dart\Models\Dart;
use App\Modules\Core\Jobs\BaseJob;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\Dart\Notifications\TourOperator\Report\TourOperatorSubmittedReportToDart;

final class NotifyDartOfANewReport extends BaseJob
{
    private Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function handle(): void
    {
        foreach (Dart::cursor() as $dart) {
            $dart->user->notify(new TourOperatorSubmittedReportToDart($this->report));
        }
    }
}
