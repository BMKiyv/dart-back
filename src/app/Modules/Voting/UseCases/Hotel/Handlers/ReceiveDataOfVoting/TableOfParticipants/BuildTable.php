<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\ReceiveDataOfVoting\TableOfParticipants;

use App\Modules\Voting\Models\Hotel\ParticipantsOfVoting;
use App\Modules\Voting\Presenters\ParticipantOfVotingPresenter;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\Voting\UseCases\Hotel\Handlers\ReceiveDataOfVoting\TableOfParticipants\Sorts\SortsConfiguration;
use App\Modules\Voting\UseCases\Hotel\Handlers\ReceiveDataOfVoting\TableOfParticipants\Filters\FiltersConfiguration;

/**
 * @property $model ParticipantsOfVoting
 */
final class BuildTable extends BaseBuildingTable
{
    private string $votingUUID;

    public function __construct(string $votingUUID)
    {
        $this->votingUUID = $votingUUID;

        parent::__construct();
    }

    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new ParticipantsOfVoting,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(ParticipantOfVotingPresenter::class);
    }

    protected function prepareBuilder(): void
    {
        $this->builder->where('hotel_categorization_voting_uuid', $this->votingUUID);
    }
}
