<?php

namespace App\Modules\TourOperator\Presenters\Report\StructureForRenderingForm;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Core\Presenter\EloquentPresenter;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\Models\Report\CreatedForm\CriterionValue;

final class ReportPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "name",
        "filing_status",
        "review_status",
        "signed_at",
        "is_viewed",
        "criteria",
        "archive",
    ];

    protected function prepareChildPresenters(): void
    {
        EloquentPresenter::setPresenter(CriterionValue::class, CriterionValuePresenter::class);
    }

    public function getCriteriasPresent()
    {
        return $this->model->getRelationValue('criterias');
    }

    public function getArchivePresent()
    {
        return $this->model->getFirstMedia(Report::$nameOfMediaCollectionForArchive);
    }
}
