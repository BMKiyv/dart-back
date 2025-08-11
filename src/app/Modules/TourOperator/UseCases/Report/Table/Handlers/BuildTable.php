<?php

namespace App\Modules\TourOperator\UseCases\Report\Table\Handlers;

use Illuminate\Support\Facades\Auth;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\TourOperator\Presenters\Report\TableOfReportsPresenter;
use App\Modules\TourOperator\UseCases\Report\Table\Sorts\SortsConfiguration;
use App\Modules\TourOperator\UseCases\Report\Table\Filters\FiltersConfiguration;

final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new Report,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfReportsPresenter::class);
    }

    protected function prepareBuilder(): void
    {
        $this->builder->where('user_uuid', Auth::id());
    }
}
