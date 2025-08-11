<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\Internal;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;

abstract class BaseHandler implements CaseHandler
{
    protected VotingForHotelCategorization $vote;

    public function __construct(VotingForHotelCategorization $vote)
    {
        $this->vote = $vote;
    }
}
