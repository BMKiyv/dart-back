<?php

namespace App\Modules\ContentAdministrator\UseCases\Presentation\Table\Handlers;

use App\Modules\ContentAdministrator\Models\Presentation;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\ContentAdministrator\Presenters\TableOfPresentationsPresenter;
use App\Modules\ContentAdministrator\UseCases\Presentation\Table\Sorts\SortsConfiguration;
use App\Modules\ContentAdministrator\UseCases\Presentation\Table\Filters\FiltersConfiguration;

/**
 * @property Presentation $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new Presentation,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfPresentationsPresenter::class);
        $this->model->fieldsForSearchingAsBasic = [
            'title',
        ];
        $this->model->fieldsForSearchingByRelation = [
            'author' => [
                'full_name',
            ],
        ];
    }
}
