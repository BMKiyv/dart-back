<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\ContentAdministrator;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\DTO\Users\ContentAdministrator\CreateContentAdministratorDTO;
use App\Modules\AccessAdministrator\DTO\Users\ContentAdministrator\UpdateContentAdministratorDTO;
use App\Modules\AccessAdministrator\Http\Requests\ContentAdministrator\CreateContentAdministratorRequest;
use App\Modules\AccessAdministrator\Http\Requests\ContentAdministrator\UpdateContentAdministratorRequest;
use App\Modules\AccessAdministrator\UseCases\ContentAdministrator\ActionsWithContentAdministrator\ContentAdministratorService;

final class ContentAdministratorController extends BaseController
{
    protected ContentAdministratorService $service;

    public function __construct()
    {
        $this->service = new ContentAdministratorService;

        $this->middleware('logging');
    }

    public function create(CreateContentAdministratorRequest $request): JsonResponse
    {
        $user = $this->service->create(CreateContentAdministratorDTO::fromArray($request->validated()));

        $this->actionForLogging = 'created_new_user_the_content_administrator';
        return $this->response('User created!', compact('user'));
    }

    public function update(UpdateContentAdministratorRequest $request): JsonResponse
    {
        $user = $this->service->update(UpdateContentAdministratorDTO::fromArray($request->validated()));

        $this->actionForLogging = 'updated_user_the_content_administrator';
        return $this->response('User updated!', compact('user'));
    }
}
