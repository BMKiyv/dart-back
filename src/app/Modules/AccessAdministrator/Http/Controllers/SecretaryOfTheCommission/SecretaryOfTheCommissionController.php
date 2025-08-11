<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\SecretaryOfTheCommission;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\DTO\Users\SecretaryOfTheCommission\CreateSecretaryOfTheCommissionDTO;
use App\Modules\AccessAdministrator\DTO\Users\SecretaryOfTheCommission\UpdateSecretaryOfTheCommissionDTO;
use App\Modules\AccessAdministrator\Http\Requests\SecretaryOfTheCommission\CreateSecretaryOfTheCommissionRequest;
use App\Modules\AccessAdministrator\Http\Requests\SecretaryOfTheCommission\UpdateSecretaryOfTheCommissionRequest;
use App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\ActionsWithSecretaryOfTheCommissions\SecretaryOfTheCommissionService;

final class SecretaryOfTheCommissionController extends BaseController
{
    protected SecretaryOfTheCommissionService $service;

    public function __construct()
    {
        $this->service = new SecretaryOfTheCommissionService;

        $this->middleware('logging');
    }

    public function create(CreateSecretaryOfTheCommissionRequest $request): JsonResponse
    {
        $user = $this->service->create(CreateSecretaryOfTheCommissionDTO::fromArray($request->validated()));

        $this->actionForLogging = 'created_new_user_the_secretary_of_the_commission';
        return $this->response('User created!', compact('user'));
    }

    public function update(UpdateSecretaryOfTheCommissionRequest $request): JsonResponse
    {
        $user = $this->service->update(UpdateSecretaryOfTheCommissionDTO::fromArray($request->validated()));

        $this->actionForLogging = 'updated_user_the_secretary_of_the_commission';
        return $this->response('User updated!', compact('user'));
    }
}
