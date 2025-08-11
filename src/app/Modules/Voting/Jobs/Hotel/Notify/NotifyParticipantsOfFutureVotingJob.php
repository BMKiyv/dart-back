<?php

namespace App\Modules\Voting\Jobs\Hotel\Notify;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\Voting\Notifications\FutureVoting;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;

final class NotifyParticipantsOfFutureVotingJob extends BaseJob
{
    private VotingForHotelCategorization $voting;

    public function __construct(VotingForHotelCategorization $voting)
    {
        $this->voting = $voting;
    }

    public function handle(): void
    {
        foreach ($this->voting->participants()->cursor() as $participant) {
            $participant->user->notify(new FutureVoting($this->voting));
        }
    }
}
