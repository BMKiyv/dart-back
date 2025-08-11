<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\CheckStatus;

use Carbon\Carbon;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Voting\Jobs\Hotel\Notify\NotifyParticipantsWhenVotingStartsJob;

final class PrepareVotingToStart implements CaseHandler
{
    public function handle(): void
    {
       $voting = VotingForHotelCategorization::query()
           ->where('status', VotingForHotelCategorization::VOTING_STATUS_THE_SCHEDULED)
           ->whereDate('start_date', '<=', Carbon::now());

       foreach ($voting->cursor() as $vote) {
           $vote->update([
               'status' => VotingForHotelCategorization::VOTING_STATUS_THE_IN_PROGRESS,
           ]);

           NotifyParticipantsWhenVotingStartsJob::dispatch($vote);
       }
    }
}
