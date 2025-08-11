<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\CertificationAgency;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\UseCases\CertificationAgency\TableOfCertificationAgencies\TableOfCertificationAgenciesService;

final class TableOfCertificationAgenciesController extends BaseController
{
    protected TableOfCertificationAgenciesService $service;

    public function __construct()
    {
        $this->service = new TableOfCertificationAgenciesService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of certification-agencies!', compact('table'));
    }
}
