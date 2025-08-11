<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\Commissioner;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\DTO\Users\Commissioner\CreateCommissionerDTO;
use App\Modules\AccessAdministrator\DTO\Users\Commissioner\UpdateCommissionerDTO;
use App\Modules\AccessAdministrator\Http\Requests\Commissioner\CreateCommissionerRequest;
use App\Modules\AccessAdministrator\Http\Requests\Commissioner\UpdateCommissionerRequest;
use App\Modules\AccessAdministrator\UseCases\Commissioner\ActionsWithCommissioner\CommissionerService;

final class CommissionerController extends BaseController
{
    protected CommissionerService $service;

    public function __construct()
    {
        $this->service = new CommissionerService;

        $this->middleware('logging');
    }

    public function create(CreateCommissionerRequest $request): JsonResponse
    {
        $user = $this->service->create(CreateCommissionerDTO::fromArray($request->validated()));

        $this->actionForLogging = 'created_new_user_the_commissioner';
        return $this->response('User created!', compact('user'));
    }

    public function update(UpdateCommissionerRequest $request): JsonResponse
    {
        $user = $this->service->update(UpdateCommissionerDTO::fromArray($request->validated()));

        $this->actionForLogging = 'updated_user_the_commissioner';
        return $this->response('User updated!', compact('user'));
    }
}
