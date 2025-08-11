<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\CheckStatus;

use Carbon\Carbon;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\SumUpTheVote;

final class CloseVoting implements CaseHandler
{
    public function handle(): void
    {
        $voting = VotingForHotelCategorization::query()
            ->where('status', VotingForHotelCategorization::VOTING_STATUS_THE_IN_PROGRESS)
            ->whereDate('end_date', '<=', Carbon::now());

        foreach ($voting->cursor() as $vote) {
            (new SumUpTheVote($vote))->handle();
        }
    }
}
