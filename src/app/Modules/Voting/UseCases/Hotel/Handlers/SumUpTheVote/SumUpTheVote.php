<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Voting\DTO\CostOfVotesDTO;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Voting\Jobs\Hotel\Notify\NotifyParticipantsWhenVotingEndsJob;
use App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\Internal\WinningVote;
use App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\Internal\TallyCostOfVotes;
use App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\Internal\CheckVotingForRevote;
use App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\Internal\DetermineTheWinningVote;

final class SumUpTheVote implements CaseHandler
{
    private WinningVote $winningVote;
    private CostOfVotesDTO $costOfVotesDTO;
    private VotingForHotelCategorization $vote;

    public function __construct(VotingForHotelCategorization $vote)
    {
        $this->vote = $vote;
    }

    public function handle(): void
    {
        if((new CheckVotingForRevote($this->vote))->handle()) {
            return;
        }

        $this->costOfVotesDTO = (new TallyCostOfVotes($this->vote))->handle();

        $this->winningVote = (new DetermineTheWinningVote($this->costOfVotesDTO))->handle();

        $this->vote->update([
            'status' => VotingForHotelCategorization::VOTING_STATUS_THE_FINISHED_FOR_WAITING_FOR_SIGN,
            'result' => $this->winningVote->get(),
        ]);

        NotifyParticipantsWhenVotingEndsJob::dispatch($this->vote);

        \Log::info('Voting results determined!', [
            'voting_uuid' => $this->vote->getAttribute('uuid'),
            'result' => $this->winningVote->get(),
        ]);
    }
}
