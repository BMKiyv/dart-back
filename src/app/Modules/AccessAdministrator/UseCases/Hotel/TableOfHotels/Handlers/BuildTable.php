<?php

namespace App\Modules\AccessAdministrator\UseCases\Hotel\TableOfHotels\Handlers;

use App\Modules\Hotel\Models\Hotel;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\AccessAdministrator\Presenters\Hotel\TableOfHotelsPresenter;
use App\Modules\AccessAdministrator\UseCases\Hotel\TableOfHotels\Sorts\SortsConfiguration;
use App\Modules\AccessAdministrator\UseCases\Hotel\TableOfHotels\Filters\FiltersConfiguration;

/**
 * @property Hotel $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new Hotel,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfHotelsPresenter::class);
        $this->model->fieldsForSearchingAsBasic = [
            "title",
            "code_main",
            "name_of_legal_entity",
            "mail_address",
            "date_of_state_registration",
        ];
        $this->model->fieldsForSearchingByRelation = [
            "settlement" => [
                'name',
            ],
        ];
    }

    protected function prepareBuilder(): void
    {
        $this->builder->leftJoin('settlements', 'settlements.id', '=', 'users_with_role_the_hotel.settlement_id');
        $this->builder->select('users_with_role_the_hotel.*', 'settlements.name as settlement');
    }
}
