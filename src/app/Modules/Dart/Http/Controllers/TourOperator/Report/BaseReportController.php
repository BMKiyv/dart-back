<?php

namespace App\Modules\Dart\Http\Controllers\TourOperator\Report;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\Dart\Http\Requests\TourOperator\Report\ApproveReportRequest;
use App\Modules\Dart\UseCases\TourOperator\Report\Action\ReportOfTourOperatorService;
use App\Modules\Dart\Http\Requests\TourOperator\Report\ReturnReportToRefinementRequest;
use App\Modules\Dart\Http\Requests\TourOperator\Report\GetFlagIndicatingWhetherTheDARTAddedCommentRequest;

final class BaseReportController extends BaseController
{
    protected ReportOfTourOperatorService $service;

    public function __construct()
    {
        $this->service = new ReportOfTourOperatorService;

        $this->middleware('logging', [
            'only' => [
                'returnReportToRefinement',
                'approveReport',
            ],
        ]);
    }

    public function returnReportToRefinement(ReturnReportToRefinementRequest $request): JsonResponse
    {
        $request->checkIsAllowed();

        $this->service->returnToRefinement($request->input('uuid'));

        $this->actionForLogging = 'dart_report_returned_to_refinement';
        return $this->response('Report returned to refinement!');
    }

    public function approveReport(ApproveReportRequest $request): JsonResponse
    {
        $this->service->approve($request->input('uuid'));

        $this->actionForLogging = 'dart_report_approved';
        return $this->response('Report approved!');
    }

    public function getFlagIndicatingWhetherTheDARTAddedComment(GetFlagIndicatingWhetherTheDARTAddedCommentRequest $request): JsonResponse
    {
        $exists_comment = $this->service->getFlagIndicatingWhetherTheDARTAddedComment($request->input('uuid'));

        return $this->response('Flag indicating whether the DART added comment. For sending report to refinement!', compact('exists_comment'));
    }
}
