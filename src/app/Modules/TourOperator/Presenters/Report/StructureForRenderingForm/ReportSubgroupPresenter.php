<?php

namespace App\Modules\TourOperator\Presenters\Report\StructureForRenderingForm;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Core\Presenter\EloquentPresenter;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Modules\TourOperator\Models\Report\ReportCriterion;

final class ReportSubgroupPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "title",
        "level",
        "order_position",
        "criterias",
    ];

    protected function prepareChildPresenters(): void
    {
        EloquentPresenter::setPresenter(ReportCriterion::class, ReportCriterionPresenter::class);
    }

    public function getCriteriasPresent()
    {
        return $this->model->criterias()->orderBy('order_position')->showForCreatedReport()->get();
    }
}
