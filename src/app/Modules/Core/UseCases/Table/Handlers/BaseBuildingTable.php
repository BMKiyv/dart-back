<?php

namespace App\Modules\Core\UseCases\Table\Handlers;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\Models\SearchingByLikeInTable;
use App\Modules\Core\Elasticsearch\ElasticsearchModel;
use App\Modules\Core\Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration;
use App\Modules\Core\UseCases\Table\Filters\BaseFiltersConfiguration;

abstract class BaseBuildingTable implements CaseHandler
{
    protected BaseModel $model;
    protected QueryBuilder $builder;
    private SortsConfiguration $sortsConfiguration;
    private BaseFiltersConfiguration $filtersConfiguration;

    public function __construct()
    {
        $this->prepareConfiguration();
    }

    abstract public function prepareConfiguration(): void;

    public function setConfiguration(
        BaseModel $model,
        SortsConfiguration $sortsConfiguration,
        BaseFiltersConfiguration $filtersConfiguration
    ): void {
        $this->model = $model;
        $this->sortsConfiguration = $sortsConfiguration;
        $this->filtersConfiguration = $filtersConfiguration;
    }

    public function handle()
    {
        $this->prepareModel();

        $this->builder = QueryBuilder::for($this->model);

        $this->prepareBuilder();

        $this->builder->allowedFilters($this->filtersConfiguration->get());

        $this->prepareDefaultSort();
        $this->builder->allowedSorts($this->sortsConfiguration->get());

        $this->search();

        return $this->builder->apiPaginate();
    }

    protected function prepareDefaultSort(): void
    {
        if(config('app.table_default_sort_on')) {
            if(in_array('created_at', $this->sortsConfiguration->get())) {
                $this->builder->defaultSort('-created_at');
            }
        }
    }

    protected function search(): void
    {
        if($search = request('search')) {
            if($this->model instanceof ElasticsearchModel) {
                $this->builder->whereIn($this->model->getTable() . '.' . $this->model->getKeyName(), $this->model->searchByElasticGetIDS($search));
            } elseif ($this->model instanceof SearchingByLikeInTable) {
                $this->builder->simpleSearch($search);
            }
        }
    }

    protected function prepareModel(): void
    {

    }

    protected function prepareBuilder(): void
    {

    }
}
