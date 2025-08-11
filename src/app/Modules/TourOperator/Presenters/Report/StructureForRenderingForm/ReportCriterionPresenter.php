<?php

namespace App\Modules\TourOperator\Presenters\Report\StructureForRenderingForm;

use Yaro\Presenter\AbstractPresenter;

final class ReportCriterionPresenter extends AbstractPresenter
{
    protected $arrayable = [
        "uuid",
        "title",
        "mask",
        "type",
        "order_position",
        "sum_of",
        "classnames",
        "validation",
        "options",
        "value",
    ];

    public function getOptionsPresent()
    {
        return $this->model->getRelationValue('options');
    }

    public function getSumOfPresent(): array
    {
        return $this->model->relations()->pluck('child_criterion_uuid')->toArray();
    }
}
