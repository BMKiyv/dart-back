<?php

namespace App\Modules\TourOperator\Http\Controllers\Report;

use Illuminate\Http\JsonResponse;
use App\Modules\TourOperator\DTO\Report\EditReportDTO;
use App\Modules\TourOperator\DTO\Report\SaveReportDTO;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\TourOperator\UseCases\Report\Form\ReportService;
use App\Modules\TourOperator\Http\Requests\Report\GetReportRequest;
use App\Modules\TourOperator\Http\Requests\Report\EditReportRequest;
use App\Modules\TourOperator\Http\Requests\Report\SignReportRequest;
use App\Modules\TourOperator\Http\Requests\Report\DeleteReportRequest;
use App\Modules\TourOperator\Http\Requests\Report\CreateReportAsDraftRequest;
use App\Modules\TourOperator\Http\Requests\Report\GetStructureForRenderingFormRequest;

final class ReportController extends BaseController
{
    protected ReportService $service;

    public function __construct()
    {
        $this->service = new ReportService;

        $this->middleware("auth", ['only' => ['getStructureForRenderingForm', 'getReport']]);
        $this->middleware("logging", [
            'except' => [
                'getReport',
                'getStructureForRenderingForm',
            ],
        ]);
    }

    public function getStructureForRenderingForm(GetStructureForRenderingFormRequest $request): JsonResponse
    {
        $structure = $this->service->getStructureForRenderingForm($request->input('report_uuid'));

        return $this->response('Structure for rendering form!', compact('structure'));
    }

    public function getReport(GetReportRequest $request): JsonResponse
    {
        $report = $this->service->getReport($request->input('report_uuid'));

        return $this->response('Report!', compact('report'));
    }

    public function createReportAsDraft(CreateReportAsDraftRequest $request): JsonResponse
    {
        $request->checkIsAllowed();

        /** @var SaveReportDTO $reportDTO */
        $reportDTO = SaveReportDTO::fromArray($request->validated());

        $report = $this->service->createReportAsDraft($reportDTO);

        $this->actionForLogging = 'created_report_as_draft';
        return $this->response('Report added in draft!', compact('report'));
    }

    public function editReport(EditReportRequest $request): JsonResponse
    {
        /** @var EditReportDTO $reportDTO */
        $reportDTO = EditReportDTO::fromArray($this->convertArrayKeysToCamelCase($request->validated()));

        $report = $this->service->editReport($reportDTO);

        $this->actionForLogging = 'edited_report';
        return $this->response('Report edited!', compact('report'));
    }

    public function signReport(SignReportRequest $request): JsonResponse
    {
        $request->checkIsAllowed();

        $report = $this->service->signReport(
            $request->input('raw_sign'),
            $request->input('report_uuid')
        );

        $this->actionForLogging = 'signed_report';
        return $this->response('Report successfully signed!', compact('report'));
    }

    public function deleteReport(DeleteReportRequest $request): JsonResponse
    {
        $this->service->deleteReport($request->input('report_uuid'));

        $this->actionForLogging = 'deleted_report';
        return $this->response('Report deleted!');
    }
}
