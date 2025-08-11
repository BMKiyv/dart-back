<?php

namespace App\Modules\PresidingCommissioner\Http\Controllers\Hotel\Voting;

use Illuminate\Http\JsonResponse;
use App\Modules\Core\Http\Controllers\BaseController;
use App\Modules\Voting\UseCases\Hotel\VotingForHotelCategorizationService;
use App\Modules\PresidingCommissioner\Http\Requests\Hotel\Voting\ToVoteRequest;

final class VotingController extends BaseController
{
    protected VotingForHotelCategorizationService $service;

    public function __construct()
    {
        $this->service = new VotingForHotelCategorizationService;

        $this->middleware('logging');
    }

    public function toVote(ToVoteRequest $request): JsonResponse
    {
        $request->checkAllowedToVote();

        $this->service->toVote(
            $request->input('voting_uuid'),
            $request->input('vote'),
        );

        $this->actionForLogging = 'commissioner_voted';
        return $this->response('Your vote has been accepted!');
    }
}
