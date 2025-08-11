<?php

namespace App\Modules\CertificationAgency\Presenters\Categorization\StructureForRenderingForm;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Core\Presenter\EloquentPresenter;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;

final class CategorizationSubgroupPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "title",
        "order_position",
        "level",
        "criterias",
    ];

    protected function prepareChildPresenters(): void
    {
        EloquentPresenter::setPresenter(CategorizationCriterion::class, CategorizationCriterionPresenter::class);
    }

    public function getCriteriasPresent()
    {
        return $this->model->criterias()->orderBy('order_position')->showForCreatedApplication()->get();
    }
}
