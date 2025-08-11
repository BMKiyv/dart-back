<?php

namespace App\Modules\CertificationAgency\Http\Controllers\Categorization;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Comment\CommentService;
use App\Modules\CertificationAgency\Http\Requests\CategorizationRequest\GetCommentsRequest;

final class CommentController extends BaseController
{
    protected CommentService $service;

    public function __construct()
    {
        $this->service = new CommentService;
    }

    public function getComments(GetCommentsRequest $request): JsonResponse
    {
        $criterias = $this->service->getComments($request->input('categorization_application_uuid'));

        return $this->response('Comments!', compact('criterias'));
    }
}
