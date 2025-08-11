<?php

namespace App\Modules\Dart\Http\Controllers\Hotel\CategorizationApplication;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\Dart\Http\Requests\Hotel\CategorizationApplication\GetCategorizationApplicationRequest;
use App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Operation\CategorizationApplicationService;
use App\Modules\Dart\Http\Requests\Hotel\CategorizationApplication\GetFlagIndicatingWhetherTheDARTAddedCommentRequest;
use App\Modules\Dart\Http\Requests\Hotel\CategorizationApplication\ReturnCategorizationApplicationToRefinementRequest;
use App\Modules\Dart\Http\Requests\Hotel\CategorizationApplication\TransferCategorizationApplicationToCommissionRequest;

final class BaseCategorizationApplicationController extends BaseController
{
    protected CategorizationApplicationService $service;

    public function __construct()
    {
        $this->service = new CategorizationApplicationService;

        $this->middleware('logging', [
            'only' => [
                'returnCategorizationApplicationToRefinement',
                'transferCategorizationApplicationToCommission',
            ],
        ]);
    }

    public function returnCategorizationApplicationToRefinement(ReturnCategorizationApplicationToRefinementRequest $request): JsonResponse
    {
        $request->checkIsAllowed();

        $this->service->returnToRefinement($request->input('uuid'));

        $this->actionForLogging = 'dart_categorization_application_returned_to_refinement';
        return $this->response('Categorization application returned to refinement!');
    }

    public function getFlagIndicatingWhetherTheDARTAddedComment(GetFlagIndicatingWhetherTheDARTAddedCommentRequest $request): JsonResponse
    {
        $exists_comment = $this->service->getFlagIndicatingWhetherTheDARTAddedComment($request->input('uuid'));

        return $this->response('Flag indicating whether the DART added comment. For sending application to refinement!', compact('exists_comment'));
    }

    public function transferCategorizationApplicationToCommission(TransferCategorizationApplicationToCommissionRequest $request): JsonResponse
    {
        $this->service->transferToCommission($request->input('uuid'));

        $this->actionForLogging = 'dart_categorization_application_transfer_to_commission';
        return $this->response('Categorization application transfer to commission!');
    }

    public function getCategorizationApplication(GetCategorizationApplicationRequest $request): JsonResponse
    {
        $categorization_application = $this->service->getCategorizationApplication($request->input('uuid'));

        return $this->response('Hotel. Categorization application!', compact('categorization_application'));
    }
}
