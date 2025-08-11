<?php

namespace App\Modules\CertificationAgency\Presenters\Categorization\StructureForRenderingForm;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;

final class CriterionValuePresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "categorization_criterion_uuid",
        "value",
    ];

    public function getValuePresent()
    {
        $typeOfCriterion = $this->model->applicationCriterion()->withTrashed()->first()->type;

        switch ($typeOfCriterion) {
            case CategorizationCriterion::TYPE_THE_FILE:
            case CategorizationCriterion::TYPE_THE_FILES:
            case CategorizationCriterion::TYPE_THE_IMAGE:
            case CategorizationCriterion::TYPE_THE_IMAGES:
                $value = $this->model->media()->get()->toArray();
                break;
            case CategorizationCriterion::TYPE_THE_SWITCHER:
                $value = (bool) $this->model->value;
                break;
            case CategorizationCriterion::TYPE_THE_SELECT:
                $value = $this->model->optionsFromSelect()->with('value')->get();
                break;
            default:
                $value = $this->model->value;
        }

        return $value;
    }
}
