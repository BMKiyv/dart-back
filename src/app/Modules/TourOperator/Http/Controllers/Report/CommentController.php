<?php

namespace App\Modules\TourOperator\Http\Controllers\Report;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\TourOperator\UseCases\Report\Comment\CommentService;
use App\Modules\TourOperator\Http\Requests\Report\GetCommentsRequest;

final class CommentController extends BaseController
{
    protected CommentService $service;

    public function __construct()
    {
        $this->service = new CommentService;

        $this->middleware('auth');
    }

    public function getComments(GetCommentsRequest $request): JsonResponse
    {
        $criterias = $this->service->getComments($request->input('report_uuid'));

        return $this->response('Comments!', compact('criterias'));
    }
}
