<?php

namespace App\Modules\Voting\UseCases\Hotel;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\Voting\UseCases\Hotel\Handlers\ToVote\ToVote;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Voting\UseCases\Hotel\Handlers\InitVoting\InitVoting;
use App\Modules\Voting\UseCases\Hotel\Handlers\SignVotingResult\SignVotingResult;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Voting\UseCases\Hotel\Handlers\ReceiveDataOfVoting\GetShortResultOfVote;
use App\Modules\Voting\UseCases\Hotel\Handlers\ReceiveDataOfVoting\TableOfParticipants\BuildTable as BuildTableOfParticipants;

final class VotingForHotelCategorizationService
{
    public function getShortResultOfVote(string $votingUUID): array
    {
        return (new GetShortResultOfVote($votingUUID))->handle();
    }

    public function getTableOfParticipants(string $votingUUID): LengthAwarePaginator
    {
        return (new BuildTableOfParticipants($votingUUID))->handle();
    }

    public function initVoting(CategorizationApplication $categorizationApplication): VotingForHotelCategorization
    {
        return (new InitVoting($categorizationApplication))->handle();
    }

    public function toVote(string $votingUUID, string $vote)
    {
        (new ToVote($votingUUID, $vote))->handle();
    }

    public function signVotingResult(string $votingUUID, string $rawSign)
    {
        (new SignVotingResult($votingUUID, $rawSign))->handle();
    }
}
