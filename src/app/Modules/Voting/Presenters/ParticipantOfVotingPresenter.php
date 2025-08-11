<?php

namespace App\Modules\Voting\Presenters;

use Yaro\Presenter\AbstractPresenter;

final class ParticipantOfVotingPresenter extends AbstractPresenter
{
    protected $arrayable = [
        "full_name",
        "position",
        "vote",
        "date_of_voting",
    ];

    public function getFullNamePresent(): string
    {
        return $this->model->user->getRelationValue('role')->full_name;
    }

    public function getPositionPresent(): string
    {
        return $this->model->user->getRelationValue('role')->position;
    }
}
