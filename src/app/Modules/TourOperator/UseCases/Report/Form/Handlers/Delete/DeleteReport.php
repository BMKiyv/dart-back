<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Delete;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class DeleteReport implements CaseHandler
{
    private string $reportUUID;
    private Report $report;

    public function __construct(string $reportUUID)
    {
        $this->reportUUID = $reportUUID;
    }

    public function handle(): void
    {
        $this->report = Report::query()
            ->where('uuid', $this->reportUUID)
            ->first();

        $this->deleteCriterias();

        $this->report->delete();
    }

    private function deleteCriterias(): void
    {
        $criterias = $this->report->criteria();

        foreach ($criterias->cursor() as $criterion) {
            $criterion->delete();
        }
    }
}
