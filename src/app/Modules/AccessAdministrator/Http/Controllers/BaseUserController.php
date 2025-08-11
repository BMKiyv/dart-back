<?php

namespace App\Modules\AccessAdministrator\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\Http\Requests\GetUserByUUIDRequest;
use App\Modules\Authorization\UseCases\Authorization\AuthorizationService;

final class BaseUserController extends BaseController
{
    protected AuthorizationService $service;

    public function __construct()
    {
        $this->service = new AuthorizationService;
    }

    public function getUser(GetUserByUUIDRequest $request): JsonResponse
    {
        $user = $this->service->getUserByUUID($request->get('user_uuid'));

        return $this->response('Data of user!', compact('user'));
    }
}
