<?php

namespace App\Modules\ContentAdministrator\UseCases\ResearchFile\Table\Handlers;

use App\Modules\ContentAdministrator\Models\ResearchFile;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\ContentAdministrator\Presenters\TableOfResearchFilePresenter;
use App\Modules\ContentAdministrator\UseCases\ResearchFile\Table\Sorts\SortsConfiguration;
use App\Modules\ContentAdministrator\UseCases\ResearchFile\Table\Filters\FiltersConfiguration;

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
        $this->model->setPresenterClass(TableOfResearchFilePresenter::class);
        $this->model->fieldsForSearchingAsBasic = [
            'title',
            'type',
        ];
        $this->model->fieldsForSearchingByRelation = [
            'author' => [
                'full_name',
            ],
        ];
    }
}
