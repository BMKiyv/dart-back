<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\CertificationAgency;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\DTO\Users\CertificationAgency\CreateCertificationAgencyDTO;
use App\Modules\AccessAdministrator\DTO\Users\CertificationAgency\UpdateCertificationAgencyDTO;
use App\Modules\AccessAdministrator\Http\Requests\CertificationAgency\CreateCertificationAgencyRequest;
use App\Modules\AccessAdministrator\Http\Requests\CertificationAgency\UpdateCertificationAgencyRequest;
use App\Modules\AccessAdministrator\UseCases\CertificationAgency\ActionsWithCertificationAgency\CertificationAgencyService;

final class CertificationAgencyController extends BaseController
{
    protected CertificationAgencyService $service;

    public function __construct()
    {
        $this->service = new CertificationAgencyService;

        $this->middleware('logging');
    }

    public function create(CreateCertificationAgencyRequest $request): JsonResponse
    {
        $user = $this->service->create(CreateCertificationAgencyDTO::fromArray($request->validated()));

        $this->actionForLogging = 'created_new_user_the_certification_agency';
        return $this->response('User created!', compact('user'));
    }

    public function update(UpdateCertificationAgencyRequest $request): JsonResponse
    {
        $user = $this->service->update(UpdateCertificationAgencyDTO::fromArray($request->validated()));

        $this->actionForLogging = 'updated_user_the_certification_agency';
        return $this->response('User updated!', compact('user'));
    }
}
