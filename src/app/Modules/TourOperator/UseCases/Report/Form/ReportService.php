<?php

namespace App\Modules\TourOperator\UseCases\Report\Form;

use Illuminate\Database\Eloquent\Collection;
use App\Modules\TourOperator\DTO\Report\EditReportDTO;
use App\Modules\TourOperator\DTO\Report\SaveReportDTO;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\GetReport;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\Edit\SignReport;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\Edit\EditReport;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\Delete\DeleteReport;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\CreateReportAsDraft;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\GetStructureForRenderingForm;

final class ReportService
{
    public function getStructureForRenderingForm(?string $uuid = null): Collection
    {
        return (new GetStructureForRenderingForm($uuid))->handle();
    }

    public function getReport(string $uuid): Report
    {
        return (new getReport($uuid))->handle();
    }

    public function createReportAsDraft(SaveReportDTO $reportDTO): Report
    {
        return (new CreateReportAsDraft($reportDTO))->handle();
    }

    public function editReport(EditReportDTO $editReport): Report
    {
        return (new EditReport($editReport))->handle();
    }

    public function signReport(string $rawSign, string $uuid): Report
    {
        return (new SignReport($rawSign, $uuid))->handle();
    }

    public function deleteReport(string $uuid): void
    {
        (new DeleteReport($uuid))->handle();
    }
}
