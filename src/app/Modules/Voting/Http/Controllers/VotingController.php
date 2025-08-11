<?php

namespace App\Modules\Voting\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\Voting\Http\Requests\SignVotingResultRequest;
use App\Modules\Voting\Http\Requests\GetShortResultOfVoteRequest;
use App\Modules\Voting\UseCases\Hotel\VotingForHotelCategorizationService;

final class VotingController extends BaseController
{
    protected VotingForHotelCategorizationService $service;

    public function __construct()
    {
        $this->service = new VotingForHotelCategorizationService;

        $this->middleware('auth');
        $this->middleware('logging', [
            'only' => [
                'signVotingResult',
            ],
        ]);
    }

    public function getShortResultOfVote(GetShortResultOfVoteRequest $request): JsonResponse
    {
        $request->checkIfViewingIsAllowed();

        $voting = $this->service->getShortResultOfVote($request->input('voting_uuid'));

        return $this->response('Data of voting!', compact('voting'));
    }

    public function getTableOfParticipants(GetShortResultOfVoteRequest $request): JsonResponse
    {
        $request->checkIfViewingIsAllowed();

        $table = $this->service->getTableOfParticipants($request->input('voting_uuid'));

        return $this->response('Table of participants!', compact('table'));
    }

    public function signVotingResult(SignVotingResultRequest $request): JsonResponse
    {
        $request->checkIfAllowed();

        $this->service->signVotingResult(
            $request->get('voting_uuid'),
            $request->get('raw_sign'),
        );

        $this->actionForLogging = 'voting_result_successfully_signed';
        return $this->response('Voting result successfully signed!');
    }
}
