<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\PerformUpdateBasedOnVoting;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Voting\UseCases\Hotel\Handlers\PerformUpdateBasedOnVoting\Internal\ApproveCategorizationRequest\ApproveCategorizationRequest;
use App\Modules\Voting\UseCases\Hotel\Handlers\PerformUpdateBasedOnVoting\Internal\RevisionTheCategorizationRequest\RevisionTheCategorizationRequest;
use App\Modules\Voting\UseCases\Hotel\Handlers\PerformUpdateBasedOnVoting\Internal\DowngradeTheCategorizationRequest\DowngradeTheCategorizationRequest;
use App\Modules\Voting\UseCases\Hotel\Handlers\PerformUpdateBasedOnVoting\Internal\DeclineTheHotelCategorizationRequest\DeclineTheHotelCategorizationRequest;

final class PerformUpdateBasedOnVoting implements CaseHandler
{
    private VotingForHotelCategorization $voting;

    public function __construct(VotingForHotelCategorization $voting)
    {
        $this->voting = $voting;
    }

    public function handle(): void
    {
        $resultOfVoting = $this->voting->getAttribute('result');

        switch ($resultOfVoting) {
            case VotingForHotelCategorization::VOTING_RESULT_THE_UPGRADE:
                (new ApproveCategorizationRequest($this->voting))->handle();
                break;
            case VotingForHotelCategorization::VOTING_RESULT_THE_DOWNGRADE:
                (new DowngradeTheCategorizationRequest($this->voting))->handle();
                break;
            case VotingForHotelCategorization::VOTING_STATUS_THE_DECLINED:
                (new DeclineTheHotelCategorizationRequest($this->voting))->handle();
                break;
            case VotingForHotelCategorization::VOTING_RESULT_THE_REVISION:
                (new RevisionTheCategorizationRequest($this->voting))->handle();
                break;
        }
    }
}
