<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\ArchiveGeneration\Handlers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\UploadedFile;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\GetReport;
use App\Modules\TourOperator\UseCases\Report\Form\Handlers\GetStructureForRenderingForm;

final class BuildPDF implements CaseHandler
{
    private Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function handle(): void
    {
        $temporaryPath = (new GetTemporaryPath($this->report))->handle();

        $structure = (new GetStructureForRenderingForm($this->report->getKey()))->handle()->toArray();
        $report = (new GetReport($this->report->getKey()))->handle();
        $dateOfSignedReport = $report->getAttribute('signed_at') ?? now();
        $report = $report->toArray()['criteria']->keyBy('criterion_uuid')->toArray();

        $pdf = PDF::loadView('tour_operator::report_to_pdf.index', compact('report', 'dateOfSignedReport', 'structure'));

        $pdf->save($temporaryPath);

        $this->report->clearMediaCollection(Report::$nameOfMediaCollectionForPDF);

        $this->report
            ->addMedia(new UploadedFile($temporaryPath, config('tour_operator_report_settings.name_of_file_the_report_pdf')))
            ->toMediaCollection(Report::$nameOfMediaCollectionForPDF);
    }
}
