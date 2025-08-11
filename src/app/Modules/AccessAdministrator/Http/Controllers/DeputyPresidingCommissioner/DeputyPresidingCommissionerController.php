<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\DeputyPresidingCommissioner;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\DTO\Users\DeputyPresidingCommissioner\CreateDeputyPresidingCommissionerDTO;
use App\Modules\AccessAdministrator\DTO\Users\DeputyPresidingCommissioner\UpdateDeputyPresidingCommissionerDTO;
use App\Modules\AccessAdministrator\Http\Requests\DeputyPresidingCommissioner\CreateDeputyPresidingCommissionerRequest;
use App\Modules\AccessAdministrator\Http\Requests\DeputyPresidingCommissioner\UpdateDeputyPresidingCommissionerRequest;
use App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\ActionsWithDeputyPresidingCommissioner\DeputyPresidingCommissionerService;

final class DeputyPresidingCommissionerController extends BaseController
{
    protected DeputyPresidingCommissionerService $service;

    public function __construct()
    {
        $this->service = new DeputyPresidingCommissionerService;

        $this->middleware('logging');
    }

    public function create(CreateDeputyPresidingCommissionerRequest $request): JsonResponse
    {
        $user = $this->service->create(CreateDeputyPresidingCommissionerDTO::fromArray($request->validated()));

        $this->actionForLogging = 'created_new_user_the_deputy_presiding_commissioner';
        return $this->response('User created!', compact('user'));
    }

    public function update(UpdateDeputyPresidingCommissionerRequest $request): JsonResponse
    {
        $user = $this->service->update(UpdateDeputyPresidingCommissionerDTO::fromArray($request->validated()));

        $this->actionForLogging = 'updated_user_the_deputy_presiding_commissioner';
        return $this->response('User updated!', compact('user'));
    }
}
