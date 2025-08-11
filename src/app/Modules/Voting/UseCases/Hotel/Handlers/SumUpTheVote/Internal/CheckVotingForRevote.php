<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\Internal;

use App\Modules\Voting\Models\Hotel\ParticipantsOfVoting;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class CheckVotingForRevote extends BaseHandler
{
    public const MAX_NUMBER_OF_ABSENT_VOTES_ALLOWED = 2;

    public function handle(): bool
    {
        $notPresentVoteFromPresidingCommissioner = $this->vote->participants()
            ->where('vote', '=', ParticipantsOfVoting::VOTE_IN_WAITING)
            ->where('cost_of_vote',ParticipantsOfVoting::COST_OF_VOTE_FROM_PRESIDING_COMMISSIONER)
            ->exists();
        if($notPresentVoteFromPresidingCommissioner) {
            return $this->revote();
        }

        $numberOfAbsentVotes = $this->vote->participants()->where('vote', ParticipantsOfVoting::VOTE_IN_WAITING)->count();
        if($numberOfAbsentVotes > self::MAX_NUMBER_OF_ABSENT_VOTES_ALLOWED) {
            return $this->revote();
        }

        return false;
    }

    private function revote(): bool
    {
        $this->vote->update([
            'status' => VotingForHotelCategorization::VOTING_STATUS_THE_DECLINED,
            'result' => VotingForHotelCategorization::VOTING_RESULT_THE_REVISION,
        ]);

        /** @var CategorizationApplication $categorizationApplication */
        $categorizationApplication = $this->vote->categorizationApplication;

        $categorizationApplication->update([
            'filling_status' => CategorizationApplication::FILING_STATUS_THE_SUBMITTED,
            'review_status' => CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING_DATE,
        ]);

        return true;
    }
}
