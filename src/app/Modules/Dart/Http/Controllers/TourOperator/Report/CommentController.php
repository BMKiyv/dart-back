<?php

namespace App\Modules\Dart\Http\Controllers\TourOperator\Report;

use Illuminate\Http\JsonResponse;
use App\Modules\TourOperator\DTO\Report\CommentDTO;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\Dart\Http\Requests\TourOperator\Report\AddCommentRequest;
use App\Modules\Dart\UseCases\TourOperator\Report\Comment\CommentService;

final class CommentController extends BaseController
{
    protected CommentService $service;

    public function __construct()
    {
        $this->service = new CommentService;
    }

    public function addComment(AddCommentRequest $request): JsonResponse
    {
        /** @var CommentDTO $commentDTO */
        $commentDTO = CommentDTO::fromArray($request->validated());

        $comment = $this->service->addComment($commentDTO);

        return $this->response('Comment added!', compact('comment'));
    }
}
