<?php

namespace App\Modules\AccessAdministrator\Http\Controllers\SecretaryOfTheCommission;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\TableOfSecretaryOfTheCommissions\TableOfSecretaryOfTheCommissionsService;

final class TableOfSecretaryOfTheCommissionsController extends BaseController
{
    protected TableOfSecretaryOfTheCommissionsService $service;

    public function __construct()
    {
        $this->service = new TableOfSecretaryOfTheCommissionsService;
    }

    public function getTable(): JsonResponse
    {
        $table = $this->service->build();

        return $this->response('Table of secretary of the commissions!', compact('table'));
    }
}
