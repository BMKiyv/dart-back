<?php

namespace App\Modules\ContentAdministrator\UseCases\News\Table\Handlers;

use App\Modules\WebSite\Models\News;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\ContentAdministrator\Presenters\TableOfNewsPresenter;
use App\Modules\ContentAdministrator\UseCases\News\Table\Sorts\SortsConfiguration;
use App\Modules\ContentAdministrator\UseCases\News\Table\Filters\FiltersConfiguration;

/**
 * @property News $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new News,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfNewsPresenter::class);
        $this->model->fieldsForSearchingAsBasic = [
            'name',
            'created_at',
            'updated_at',
        ];
        $this->model->fieldsForSearchingByRelation = [
            'author' => [
                'full_name',
            ],
        ];
    }
}
