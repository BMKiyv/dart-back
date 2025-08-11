<?php

namespace App\Modules\Dart\UseCases\TourOperator\Report\Action\Handlers\EditStatus;

use Illuminate\Support\Facades\DB;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Dart\Jobs\Notify\NotifyCommissionOfANewReport;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\Dart\UseCases\TourOperator\Report\SyncReportWithModelOfTourOperator;

final class Approve implements CaseHandler
{
    private Report $report;
    private string $reportUUID;

    public function __construct(string $reportUUID)
    {
        $this->reportUUID = $reportUUID;
    }

    public function handle(): void
    {
        DB::transaction(function () {
            $this->report = Report::find($this->reportUUID);

            $this->report->update([
                'review_status' => Report::REVIEW_STATUS_THE_APPROVED,
            ]);

            (new SyncReportWithModelOfTourOperator($this->report))->handle();
        });

        NotifyCommissionOfANewReport::dispatch($this->report);
    }
}
