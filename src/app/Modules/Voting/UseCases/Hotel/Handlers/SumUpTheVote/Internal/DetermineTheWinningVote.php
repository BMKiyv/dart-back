<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\Internal;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Voting\DTO\CostOfVotesDTO;

final class DetermineTheWinningVote implements CaseHandler
{
    private CostOfVotesDTO $costOfVotesDTO;

    public function __construct(CostOfVotesDTO $costOfVotesDTO) {
        $this->costOfVotesDTO = $costOfVotesDTO;
    }

    public function handle(): WinningVote
    {
        $winningVote = array_search(max($this->costOfVotesDTO->toArray()), $this->costOfVotesDTO->toArray());

        $this->checkTheWinningVote($winningVote);

        return new WinningVote($winningVote);
    }

    private function checkTheWinningVote(string $winningVote): void
    {
        if ($this->costOfVotesDTO->{$winningVote} == 0) {
            throw new \RuntimeException('Voting error!');
        }
    }
}
