<?php

namespace App\Modules\Dart\UseCases\TourOperator\Report\Action\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

/**
 * For sending report to refinement!
 */
final class GetFlagIndicatingWhetherTheDARTAddedComment implements CaseHandler
{
    private string $reportUUID;

    public function __construct(string $reportUUID)
    {
        $this->reportUUID = $reportUUID;
    }

    public function handle(): bool
    {
        /** @var Report $Report */
        $report = Report::find($this->reportUUID);

        $latestDateOfSendingReportToReview = $report->history()
            ->latest()
            ->where('new_status', Report::REVIEW_STATUS_THE_PENDING_REVIEW)
            ->value('created_at');

        if(is_null($latestDateOfSendingReportToReview)) {
            return false;
        }

        return $report->comments()
            ->where('created_at', '>=', $latestDateOfSendingReportToReview)
            ->exists();
    }
}
