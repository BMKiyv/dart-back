<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Edit;

use Illuminate\Support\Facades\DB;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\UseCases\Sign\Signing;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\TourOperator\Models\Report\ReportCriterion;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\Jobs\Notify\NotifyDartOfANewReport;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\GetReport;
use App\Modules\TourOperator\Jobs\CreateAnArchiveOfTheSubmittedReportJob;

final class SignReport implements CaseHandler
{
    public string $rawSign;
    public string $reportUUID;
    public Report $report;

    public function __construct(string $rawSign, string $reportUUID)
    {
        $this->rawSign = $rawSign;
        $this->reportUUID = $reportUUID;
    }

    public function handle(): Report
    {
        $this->report = Report::find($this->reportUUID);

        $this->checkRequest();

        DB::transaction(function () {
            (new Signing($this->rawSign))
                ->setDataOfModel(
                    get_class(new Report),
                    $this->reportUUID,
                    'The tour-operator signs its report',
                )
                ->handle();

            $this->updateStatusInModel();

            CreateAnArchiveOfTheSubmittedReportJob::dispatch($this->report);
        });

        NotifyDartOfANewReport::dispatch($this->report);

        return (new GetReport($this->reportUUID))->handle();
    }

    private function updateStatusInModel(): void
    {
        $this->report->update([
            'filing_status' => Report::FILING_STATUS_THE_SUBMITTED,
            'review_status' => Report::REVIEW_STATUS_THE_PENDING_REVIEW,
            'signed_at' => now(),
        ]);
    }

    private function checkRequest(): void
    {
        $numberOfCompletedRequiredCriteria = ReportCriterion::whereIn('uuid', $this->report->criteria()->pluck('criterion_uuid'))->whereRaw('validation ?? ?', ['required'])->count();
        $numberOfAllRequiredCriteriaForCreatingRequest = ReportCriterion::query()->whereRaw('validation ?? ?', ['required'])->count();

        if($numberOfCompletedRequiredCriteria !== $numberOfAllRequiredCriteriaForCreatingRequest) {
            (new FormRequest)->throwValidationException(['criteria' => 'All required criteria must be filled!']);
        }
    }
}
