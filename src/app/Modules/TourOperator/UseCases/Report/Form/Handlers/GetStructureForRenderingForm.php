<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers;

use Illuminate\Container\Container;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\TourOperator\Models\Report\ReportGroup;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\Presenters\Report\StructureForRenderingForm\ReportGroupPresenter;

final class GetStructureForRenderingForm implements CaseHandler
{
    private ?string $reportUUID;

    public function __construct(?string $reportUUID = null)
    {
        $this->reportUUID = $reportUUID;
    }

    public function handle(): Collection
    {
        $this->showForCreatedReport();

        return (new ReportGroup)
            ->setPresenterClass(ReportGroupPresenter::class)
            ->newQuery()
            ->orderBy('order_position')
            ->showForCreatedReport()
            ->get();
    }

    private function showForCreatedReport()
    {
        if($this->reportUUID) {
            if($report = Report::find($this->reportUUID)) {
                $dateOfCreatedReport = $report->getAttribute('created_at')->toDateTimeString();

                Container::getInstance()->alias($dateOfCreatedReport, 'tour_operator_date_of_created_report');
            }
        }
    }
}
