<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\Internal;

use App\Modules\Voting\DTO\CostOfVotesDTO;
use App\Modules\Voting\Models\Hotel\ParticipantsOfVoting;

final class TallyCostOfVotes extends BaseHandler
{
    public function handle(): CostOfVotesDTO
    {
        $cost = [
            'upgrade' => $this->getCostOfVotes(ParticipantsOfVoting::VOTE_FOR_UPGRADE),
            'downgrade' => $this->getCostOfVotes(ParticipantsOfVoting::VOTE_FOR_DOWNGRADE),
            'declined' => $this->getCostOfVotes(ParticipantsOfVoting::VOTE_FOR_DECLINED),
            'revision' => $this->getCostOfVotes(ParticipantsOfVoting::VOTE_FOR_REVISION),
        ];

        return CostOfVotesDTO::fromArray($cost);
    }

    private function getCostOfVotes(string $vote): float
    {
        $buildersOfParticipants = $this->vote->participants();

        return $buildersOfParticipants->where('vote', $vote)->sum('cost_of_vote');
    }
}
