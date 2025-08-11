<?php

namespace App\Modules\TourOperator\Presenters\Report\StructureForRenderingForm;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\TourOperator\Models\Report\ReportCriterion;

final class CriterionValuePresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "criterion_uuid",
        "value",
    ];

    public function getValuePresent()
    {
        $typeOfCriterion = $this->model->reportCriterion()->withTrashed()->first()->type;

        switch ($typeOfCriterion) {
            case ReportCriterion::TYPE_THE_FILE:
            case ReportCriterion::TYPE_THE_FILES:
            case ReportCriterion::TYPE_THE_IMAGE:
            case ReportCriterion::TYPE_THE_IMAGES:
                $value = $this->model->media()->get()->toArray();
                break;
            case ReportCriterion::TYPE_THE_SWITCHER:
                $value = (bool) $this->model->value;
                break;
            case ReportCriterion::TYPE_THE_SELECT:
                $value = $this->model->optionsFromSelect()->with('value')->get();
                break;
            default:
                $value = $this->model->value;
        }

        return $value;
    }
}
