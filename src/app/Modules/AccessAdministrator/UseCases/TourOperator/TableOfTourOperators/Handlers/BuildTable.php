<?php

namespace App\Modules\AccessAdministrator\UseCases\TourOperator\TableOfTourOperators\Handlers;

use App\Modules\TourOperator\Models\TourOperator;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\AccessAdministrator\Presenters\TourOperator\TableOfTourOperatorsPresenter;
use App\Modules\AccessAdministrator\UseCases\TourOperator\TableOfTourOperators\Sorts\SortsConfiguration;
use App\Modules\AccessAdministrator\UseCases\TourOperator\TableOfTourOperators\Filters\FiltersConfiguration;

/**
 * @property TourOperator $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new TourOperator,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfTourOperatorsPresenter::class);
        $this->model->fieldsForSearchingAsBasic = [
            "name_of_legal_entity",
            "mail_address",
            "code_main",
            "date_of_state_registration",
        ];
    }
}
