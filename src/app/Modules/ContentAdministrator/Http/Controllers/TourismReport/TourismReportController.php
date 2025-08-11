<?php

namespace App\Modules\ContentAdministrator\Http\Controllers\TourismReport;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\ContentAdministrator\DTO\QuarterlyReportDTO;
use App\Modules\ContentAdministrator\Http\Requests\Statistics\DownloadTemplateRequest;
use App\Modules\ContentAdministrator\Http\Requests\Statistics\GetTourismReportsRequest;
use App\Modules\ContentAdministrator\Http\Requests\Statistics\CreateQuarterlyReportRequest;
use App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\TourismReportService;

final class TourismReportController extends BaseController
{
    protected TourismReportService $service;

    public function __construct()
    {
        $this->service = new TourismReportService;

        $this->middleware('logging', [
            'only' => 'uploadQuarterlyReport',
        ]);
    }

    public function getTourismReports(GetTourismReportsRequest $request): JsonResponse
    {
        $tourism_reports = $this->service->getTourismReports($request->get('type'));

        return $this->response('Tourism report archive', compact('tourism_reports'));
    }

    public function uploadQuarterlyReport(CreateQuarterlyReportRequest $request): JsonResponse
    {
        $quarterlyReport = QuarterlyReportDTO::fromArray($this->convertArrayKeysToCamelCase($request->validated()));

        if(in_array($request->type, ['inbound_tourism', 'outbound_tourism'])) {
            $this->service->uploadQuarterlyReport($quarterlyReport);
        } else if(in_array($request->type, ['tax_revenues'])) {
            $this->service->uploadTaxRevenuesReport($quarterlyReport);
        }

        $this->actionForLogging = 'tourism_report_uploaded';
        return $this->response();
    }

    public function getURLOfTemplate(DownloadTemplateRequest $request): JsonResponse
    {
        $url = $this->service->getURLOfTemplate(
            $request->get('type'),
            $request->get('year'),
            $request->get('quarter')
        );

        return $this->response('Tourism report. Link to template', compact('url'));
    }
}
