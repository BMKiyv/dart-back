<?php

namespace App\Modules\Commissioner\Presenters\Hotel;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;

final class TableOfVotingPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "name_of_legal_entity",
        "categorization_name",
        "number",
        "submitted_at",
        "voting",
        "voting_at",
        "filing_status",
        "review_status",
    ];

    public function getNameOfLegalEntityPresent()
    {
        return $this->model->hotel()->value('name_of_legal_entity');
    }

    public function getVotingPresent(): array
    {
        return $this->model->hasOne(VotingForHotelCategorization::class, 'hotel_categorization_application_uuid')
            ->where('start_date', $this->model->voting_at)
            ->latest()
            ->select(['uuid', 'status'])
            ->first()
            ->toArray();
    }

}
