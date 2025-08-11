<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\SumUpTheVote\Internal;

use App\Modules\Voting\Models\Hotel\ParticipantsOfVoting;

final class WinningVote
{
    private string $vote;

    public function __construct(string $vote)
    {
        $this->setVote($vote);
    }

    private function setVote(string $vote): void
    {
        $this->checkVote($vote);

        $this->vote = $vote;
    }

    private function checkVote(string $vote): void
    {
        $constant = ParticipantsOfVoting::class . '::VOTE_FOR_' . strtoupper($vote);
        if(! defined($constant)) {
            throw new \RuntimeException('Vote not found!');
        }
    }

    public function get(): string
    {
        return $this->vote;
    }
}
