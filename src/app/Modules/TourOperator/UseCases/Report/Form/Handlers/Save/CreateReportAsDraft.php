<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\DTO\Report\SaveReportDTO;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\GetReport;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\SaveCriteria;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\DefineNameOfReportModel;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\Checking\CheckReportsCriterias;

final class CreateReportAsDraft implements CaseHandler
{
    private SaveReportDTO $reportDTO;

    public function __construct(SaveReportDTO $reportDTO)
    {
        $this->reportDTO = $reportDTO;
    }

    public function handle(): Report
    {
        $this->checkRequest();

        DB::transaction(function () {
            $this->createCategorizationApplication();

            (new SaveCriteria($this->reportDTO))->handle();
        });

        return (new GetReport($this->reportDTO->report->uuid))->handle();
    }

    private function createCategorizationApplication(): void
    {
        $this->reportDTO->report = Report::create([
            'user_uuid' => Auth::id(),
            'filing_status' => Report::FILING_STATUS_THE_DRAFT,
            'review_status' => Report::REVIEW_STATUS_THE_WAITING_FOR_SUBMISSION,
            'name' => (new DefineNameOfReportModel($this->reportDTO))->handle(),
        ]);
    }

    private function checkRequest(): void
    {
        $this->reportDTO = (new CheckReportsCriterias($this->reportDTO))->handle();
    }
}
