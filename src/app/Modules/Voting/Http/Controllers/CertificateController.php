<?php

namespace App\Modules\Voting\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\Voting\DTO\BaseDataAboutCertificateDTO;
use App\Modules\Voting\Http\Requests\Certificate\SaveDataAboutCertificateRequest;
use App\Modules\Voting\UseCases\Hotel\Handlers\Certificate\CertificateService;
use App\Modules\Voting\Http\Requests\Certificate\GetInitialDataAboutCertificateRequest;

final class CertificateController extends BaseController
{
    protected CertificateService $service;

    public function __construct()
    {
        $this->service = new CertificateService;

        $this->middleware('auth');
        $this->middleware('logging', [
            'only' =>
                'saveDataAboutCertificateRequest'
            ],
        );
    }

    public function getInitialDataAboutCertificate(GetInitialDataAboutCertificateRequest $request): JsonResponse
    {
        $request->checkIfAllowed();

        $initial_data = $this->service->getInitialDataAboutCertificate($request->input('categorization_application_uuid'));

        return $this->response('Initial data about certificate', compact('initial_data'));
    }

    public function saveDataAboutCertificate(SaveDataAboutCertificateRequest $request): JsonResponse
    {
        $request->checkIfAllowed();
        $baseDataAboutCertificateDTO = BaseDataAboutCertificateDTO::fromArray($request->validated());

        $this->service->saveDataAboutCertificate($baseDataAboutCertificateDTO);

        $this->actionForLogging = 'voting_uploaded_data_about_new_certificate';
        return $this->response('Successful uploaded data about new certificate!');
    }
}
