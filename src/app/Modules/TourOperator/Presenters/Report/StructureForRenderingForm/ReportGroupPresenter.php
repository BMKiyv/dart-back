<?php

namespace App\Modules\TourOperator\Presenters\Report\StructureForRenderingForm;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Core\Presenter\EloquentPresenter;
use App\Modules\TourOperator\Models\Report\ReportSubgroup;

final class ReportGroupPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "order_position",
        "title",
        "subgroups",
    ];

    protected function prepareChildPresenters(): void
    {
        EloquentPresenter::setPresenter(ReportSubgroup::class, ReportSubgroupPresenter::class);
    }

    public function getSubgroupsPresent()
    {
        return $this->model->subgroups()->orderBy('order_position')->showForCreatedReport()->get();
    }
}
