<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\Internal;

use App\Modules\Voting\Models\Hotel\ParticipantsOfVoting;

final class CheckIfEveryoneVoted extends BaseHandler
{
    public function handle(): bool
    {
       return !$this->vote->participants()->where('vote', ParticipantsOfVoting::VOTE_IN_WAITING)->exists();
    }
}
