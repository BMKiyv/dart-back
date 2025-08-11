<?php

namespace App\Modules\SecretaryOfTheCommission\UseCases\Hotel\Voting\Table\Handlers;

use Illuminate\Database\Eloquent\Builder;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\SecretaryOfTheCommission\Presenters\Hotel\TableOfVotingPresenter;
use App\Modules\SecretaryOfTheCommission\UseCases\Hotel\Voting\Table\Sorts\SortsConfiguration;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\SecretaryOfTheCommission\UseCases\Hotel\Voting\Table\Filters\FiltersConfiguration;

final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new CategorizationApplication,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfVotingPresenter::class);
        $this->model->fieldsForSearchingByRelation = [
            'hotel' => [
                'name_of_legal_entity',
            ],
        ];
    }

    protected function prepareBuilder(): void
    {
        $this->builder->where('filing_status', CategorizationApplication::FILING_STATUS_THE_SUBMITTED);
        $this->builder->where(function (Builder $builder) {
            $builder->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING);
            $builder->orWhere('review_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING_DATE_SIGNED);
        });
    }
}
