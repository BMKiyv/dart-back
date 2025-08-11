<?php

namespace App\Modules\WebSite\UseCases\Presentation\Table\Handlers;

use App\Modules\ContentAdministrator\Models\Presentation;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\WebSite\UseCases\Presentation\Table\Sorts\SortsConfiguration;
use App\Modules\WebSite\Presenters\Presentation\TableOfPresentationsPresenter;
use App\Modules\WebSite\UseCases\Presentation\Table\Filters\FiltersConfiguration;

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
        config(['json-api-paginate.max_results' => 500]);

        $this->model->setPresenterClass(TableOfPresentationsPresenter::class);
        $this->model->fieldsForSearchingAsBasic = [
            'title',
        ];
    }
}
