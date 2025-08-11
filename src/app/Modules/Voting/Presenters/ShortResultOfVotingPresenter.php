<?php

namespace App\Modules\Voting\Presenters;

use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Voting\Models\Hotel\ParticipantsOfVoting;
use Yaro\Presenter\AbstractPresenter;

final class ShortResultOfVotingPresenter extends AbstractPresenter
{
    protected $arrayable = [
        "votes",
        "status",
        "result",
        "schedule_attachment",
    ];

    public function getVotesPresent(): array
    {
        $votes_for_upgrade = $this->getCountVotes(ParticipantsOfVoting::VOTE_FOR_UPGRADE);
        $votes_for_downgrade = $this->getCountVotes(ParticipantsOfVoting::VOTE_FOR_DOWNGRADE);
        $votes_for_declined = $this->getCountVotes(ParticipantsOfVoting::VOTE_FOR_DECLINED);
        $votes_for_revision = $this->getCountVotes(ParticipantsOfVoting::VOTE_FOR_REVISION);

        return compact('votes_for_upgrade', 'votes_for_downgrade', 'votes_for_declined', 'votes_for_revision');
    }

    public function getScheduleAttachmentPresent(): array
    {
        return $this->model->categorizationApplication->getMedia(CategorizationApplication::$nameOfMediaCollectionForScheduleAttachment)->toArray();
    }

    private function getCountVotes(string $vote): int
    {
        $buildersOfParticipants = $this->model->participants();

        return $buildersOfParticipants->where('vote', $vote)->count();
    }
}
