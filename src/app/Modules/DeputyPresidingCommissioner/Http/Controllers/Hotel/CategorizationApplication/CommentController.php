<?php

namespace App\Modules\DeputyPresidingCommissioner\Http\Controllers\Hotel\CategorizationApplication;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\Hotel\DTO\CategorizationRequest\CommentDTO;
use App\Modules\DeputyPresidingCommissioner\UseCases\Hotel\CategorizationApplications\Comment\CommentService;
use App\Modules\DeputyPresidingCommissioner\Http\Requests\Hotel\CategorizationApplication\Comment\AddCommentRequest;
use App\Modules\DeputyPresidingCommissioner\Http\Requests\Hotel\CategorizationApplication\Comment\GetCommentsRequest;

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

        $result = $this->service->addComment($commentDTO);

        return $this->response('Comment added!', compact('result'));
    }

    public function getComments(GetCommentsRequest $request): JsonResponse
    {
        $criterias = $this->service->getComments($request->input('categorization_application_uuid'));

        return $this->response('Comments!', compact('criterias'));
    }
}
