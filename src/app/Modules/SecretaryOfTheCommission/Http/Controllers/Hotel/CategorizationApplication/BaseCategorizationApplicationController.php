<?php

namespace App\Modules\SecretaryOfTheCommission\Http\Controllers\Hotel\CategorizationApplication;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\SecretaryOfTheCommission\Http\Requests\Hotel\CategorizationApplication\GetCategorizationApplicationRequest;
use App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Operation\CategorizationApplicationService;
use App\Modules\SecretaryOfTheCommission\Http\Requests\Hotel\CategorizationApplication\SetVotingDateInCategorizationApplicationRequest;
use App\Modules\SecretaryOfTheCommission\Http\Requests\Hotel\CategorizationApplication\SignVotingDateInCategorizationApplicationRequest;

final class BaseCategorizationApplicationController extends BaseController
{
    protected CategorizationApplicationService $service;

    public function __construct()
    {
        $this->service = new CategorizationApplicationService;

        $this->middleware('logging', [
            'only' => [
                'setVotingDateInCategorizationApplication',
                'signVotingDateInCategorizationApplication'
            ],
        ]);
    }

    public function getCategorizationApplication(GetCategorizationApplicationRequest $request): JsonResponse
    {
        $categorization_application = $this->service->getCategorizationApplication($request->input('uuid'));

        return $this->response('Hotel. Categorization application!', compact('categorization_application'));
    }

    public function setVotingDateInCategorizationApplication(SetVotingDateInCategorizationApplicationRequest $request): JsonResponse
    {
        $categorization_application = $this->service->setVotingDate(
            $request->input('uuid'),
            Carbon::parse($request->input('voting_date')),
            $request->file('schedule_attachment')
        );

        $this->actionForLogging = 'voting_successful_set_voting_date';
        return $this->response('Hotel. Categorization application. Successful set voting date!', compact('categorization_application'));
    }

    public function signVotingDateInCategorizationApplication(SignVotingDateInCategorizationApplicationRequest $request): JsonResponse
    {
        $categorization_application = $this->service->signVotingDate(
            $request->input('raw_sign'),
            $request->input('categorization_application_uuid')
        );

        $this->actionForLogging = 'voting_successful_signed_voting_date';
        return $this->response('Hotel. Categorization application. Successful signed voting date!', compact('categorization_application'));
    }
}
