<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\ToVote;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Voting\Models\Hotel\ParticipantsOfVoting;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\SumUpTheVote;
use App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\Internal\CheckIfEveryoneVoted;

final class ToVote implements CaseHandler
{
    private string $voting_uuid;
    private string $vote;

    public function __construct(string $voting_uuid, string $vote)
    {
        $this->voting_uuid = $voting_uuid;
        $this->vote = $vote;
    }

    public function handle(): void
    {
        $voting = VotingForHotelCategorization::find($this->voting_uuid);

        $participant = $voting->participants()
            ->where('vote', ParticipantsOfVoting::VOTE_IN_WAITING)
            ->where('user_uuid', Auth::id())
            ->first();

        $participant->update([
            'vote' => $this->vote,
            'date_of_voting' => Carbon::now(),
        ]);

        $this->sumUpTheVote($voting);
    }

    private function sumUpTheVote(VotingForHotelCategorization $voting): void
    {
        if((new CheckIfEveryoneVoted($voting))->handle()) {
            (new SumUpTheVote($voting))->handle();
        }
    }
}
