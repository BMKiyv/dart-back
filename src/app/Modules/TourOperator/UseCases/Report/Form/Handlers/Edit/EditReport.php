<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Edit;

use Illuminate\Support\Facades\DB;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\DTO\Report\EditReportDTO;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\GetReport;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\Checking\CheckReportsCriterias;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\SaveCriteria as CreateOrUpdateCriteria;

final class EditReport implements CaseHandler
{
    private EditReportDTO $reportDTO;

    public function __construct(EditReportDTO $reportDTO)
    {
        $this->reportDTO = $reportDTO;
    }

    public function handle(): Report
    {
        $this->reportDTO->report = Report::find($this->reportDTO->reportUuid);

        $this->checkRequest();

        DB::transaction(function () {
            (new DeleteAttachments($this->reportDTO))->handle();
            (new DeleteCriteria($this->reportDTO))->handle();
            (new CreateOrUpdateCriteria($this->reportDTO))->handle();
        });

        return (new GetReport($this->reportDTO->reportUuid))->handle();
    }

    private function checkRequest(): void
    {
        $this->reportDTO = (new CheckReportsCriterias($this->reportDTO))->handle();
    }
}
