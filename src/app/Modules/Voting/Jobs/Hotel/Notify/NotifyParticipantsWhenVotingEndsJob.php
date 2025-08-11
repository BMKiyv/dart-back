<?php

namespace App\Modules\Voting\Jobs\Hotel\Notify;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\SecretaryOfTheCommission\Models\SecretaryOfTheCommission;
use App\Modules\Voting\Notifications\VotingHasEnded;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\PresidingCommissioner\Models\PresidingCommissioner;
use App\Modules\DeputyPresidingCommissioner\Models\DeputyPresidingCommissioner;

final class NotifyParticipantsWhenVotingEndsJob extends BaseJob
{
    private VotingForHotelCategorization $voting;

    public function __construct(VotingForHotelCategorization $voting)
    {
        $this->voting = $voting;
    }

    public function handle(): void
    {
        foreach ($this->voting->participants()->cursor() as $participant) {
            $participant->user->notify(new VotingHasEnded($this->voting));
        }

        foreach (PresidingCommissioner::cursor() as $presidingCommissioner) {
            $presidingCommissioner->user->notify(new VotingHasEnded($this->voting));
        }

        foreach (DeputyPresidingCommissioner::cursor() as $deputyPresidingCommissioner) {
            $deputyPresidingCommissioner->user->notify(new VotingHasEnded($this->voting));
        }

        foreach (SecretaryOfTheCommission::cursor() as $secretaryOfTheCommission) {
            $secretaryOfTheCommission->user->notify(new VotingHasEnded($this->voting));
        }

        $this->voting->getRelationValue('categorizationApplication')->hotel->user->notify(new VotingHasEnded($this->voting));
    }
}
