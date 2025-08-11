<?php

namespace App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Handlers;

use App\Modules\Hotel\Models\Hotel;
use App\Modules\Registry\Models\Registry;
use App\Modules\TourOperator\Models\TourOperator;
use App\Modules\Core\Spatie\QueryBuilder\QueryBuilder;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\WebSite\Presenters\Registry\TableOfRegistryPresenter;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Sorts\ComplexSorting\FinancialSupportGuaranteeExpired;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Sorts\SortsConfiguration;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\GuardOfFilteringForSTD;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\BaseFiltersConfiguration;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\Hotel\FiltersConfigurationForHotel;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\TourOperator\FiltersConfigurationForTourOperator;
use Spatie\QueryBuilder\AllowedSort;

final class BuildTable extends BaseBuildingTable
{
    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new Registry,
            new SortsConfiguration,
            new BaseFiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfRegistryPresenter::class);
    }

    protected function prepareBuilder(): void
    {
        $this->builder->select($this->model->getTable() . '.*');

        $guardOfFilteringForSTD = new GuardOfFilteringForSTD;

        if ($guardOfFilteringForSTD->isFiltration) {
            $uuids = [];

            if ($guardOfFilteringForSTD->isAllowedFilteringForSTDTheHotel()) {
                $uuids = array_merge($uuids, QueryBuilder::for((new Hotel)->disablePresenter())
                    ->allowedFilters((new FiltersConfigurationForHotel)->get())
                    ->pluck('uuid')
                    ->toArray());
            }

            if ($guardOfFilteringForSTD->isAllowedFilteringForSTDTheTourOperator()) {
                $uuids = array_merge($uuids, QueryBuilder::for((new TourOperator)->disablePresenter())
                    ->allowedFilters((new FiltersConfigurationForTourOperator)->get())
                    ->pluck('uuid')
                    ->toArray());
            }

            $this->builder->whereIn('registry.uuid', $uuids);
        }
    }

    protected function prepareDefaultSort(): void
    {
        $this->builder->defaultSort(AllowedSort::custom('financial_support_guarantee_expired', new FinancialSupportGuaranteeExpired));
    }
}
