<?php

namespace App\Modules\CertificationAgency\Presenters\Categorization\StructureForRenderingForm;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Core\Presenter\EloquentPresenter;
use App\Modules\Hotel\Models\Categorization\CategorizationSubgroup;

final class CategorizationGroupPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "title",
        "order_position",
        "subgroups",
    ];

    protected function prepareChildPresenters(): void
    {
        EloquentPresenter::setPresenter(CategorizationSubgroup::class, CategorizationSubgroupPresenter::class);
    }

    public function getSubgroupsPresent()
    {
        return $this->model->subgroups()->orderBy('order_position')->showForCreatedApplication()->get();
    }
}
