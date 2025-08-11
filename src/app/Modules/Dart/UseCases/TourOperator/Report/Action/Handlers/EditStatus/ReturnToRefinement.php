<?php

namespace App\Modules\Dart\UseCases\TourOperator\Report\Action\Handlers\EditStatus;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class ReturnToRefinement implements CaseHandler
{
    private Report $report;
    private string $reportUUID;

    public function __construct(string $reportUUID)
    {
        $this->reportUUID = $reportUUID;
    }

    public function handle(): void
    {
        $this->report = Report::find($this->reportUUID);

        $this->report->update([
            'filing_status' => Report::FILING_STATUS_THE_DRAFT,
            'review_status' => Report::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT,
        ]);

        $this->deleteTheArchiveOfTheSubmittedReport();
    }

    private function deleteTheArchiveOfTheSubmittedReport(): void
    {
        $this->report->clearMediaCollection(Report::$nameOfMediaCollectionForPDF);
        $this->report->clearMediaCollection(Report::$nameOfMediaCollectionForArchive);
    }
}
