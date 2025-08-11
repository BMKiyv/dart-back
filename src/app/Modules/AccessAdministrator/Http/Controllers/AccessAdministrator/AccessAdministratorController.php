<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\AccessAdministrator;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\DTO\Users\AccessAdministrator\CreateAccessAdministratorDTO;
use App\Modules\AccessAdministrator\DTO\Users\AccessAdministrator\UpdateAccessAdministratorDTO;
use App\Modules\AccessAdministrator\Http\Requests\AccessAdministrator\CreateAccessAdministratorRequest;
use App\Modules\AccessAdministrator\Http\Requests\AccessAdministrator\UpdateAccessAdministratorRequest;
use App\Modules\AccessAdministrator\UseCases\AccessAdministrator\ActionsWithAccessAdministrator\AccessAdministratorService;

final class AccessAdministratorController extends BaseController
{
    protected AccessAdministratorService $service;

    public function __construct()
    {
        $this->service = new AccessAdministratorService;

        $this->middleware('logging');
    }

    public function create(CreateAccessAdministratorRequest $request): JsonResponse
    {
        $user = $this->service->create(CreateAccessAdministratorDTO::fromArray($request->validated()));

        $this->actionForLogging = 'created_new_user_the_access_administrator';
        return $this->response('User created!', compact('user'));
    }

    public function update(UpdateAccessAdministratorRequest $request): JsonResponse
    {
        $user = $this->service->update(UpdateAccessAdministratorDTO::fromArray($request->validated()));

        $this->actionForLogging = 'updated_user_the_access_administrator';
        return $this->response('User updated!', compact('user'));
    }
}
