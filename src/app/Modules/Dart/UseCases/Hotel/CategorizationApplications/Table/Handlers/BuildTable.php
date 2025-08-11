<?php

namespace App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Table\Handlers;

use Illuminate\Database\Eloquent\Builder;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Dart\Presenters\Hotel\TableOfCategorizationApplicationsPresenter;
use App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Table\Sorts\SortsConfiguration;
use App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Table\Filters\FiltersConfiguration;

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
        $this->model->setPresenterClass(TableOfCategorizationApplicationsPresenter::class);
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
            $builder->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_PENDING_REVIEW);
            $builder->orWhere('review_status', CategorizationApplication::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT);
            $builder->orWhere('review_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING_DATE);
        });
    }
}
