<?php

namespace App\Modules\WebSite\UseCases\ResearchFile\Table\Handlers;

use App\Modules\ContentAdministrator\Models\ResearchFile;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\WebSite\UseCases\ResearchFile\Table\Sorts\SortsConfiguration;
use App\Modules\WebSite\Presenters\ResearchFile\TableOfResearchFilePresenter;
use App\Modules\WebSite\UseCases\ResearchFile\Table\Filters\FiltersConfiguration;

/**
 * @property Presentation $model
 */
final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new ResearchFile,
            new SortsConfiguration,
            new FiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        config(['json-api-paginate.max_results' => 500]);

        $this->model->setPresenterClass(TableOfResearchFilePresenter::class);
        $this->model->fieldsForSearchingAsBasic = [
            'title',
            'type',
        ];
    }
}
