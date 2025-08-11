<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\ReceiveDataOfVoting;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Voting\Presenters\ShortResultOfVotingPresenter;

final class GetShortResultOfVote implements CaseHandler
{
    private string $voting_uuid;

    public function __construct(string $voting_uuid)
    {
        $this->voting_uuid = $voting_uuid;
    }

    public function handle(): array
    {
        return (new VotingForHotelCategorization)
            ->setPresenterClass(ShortResultOfVotingPresenter::class)
            ->newQuery()
            ->where('uuid', $this->voting_uuid)
            ->first()
            ->toArray();

    }
}

