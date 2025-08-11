<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\HandlersForSave;

use App\Modules\TourOperator\Models\Report\CreatedForm\CriterionValue;

final class SaveAsFile extends BaseHandlerForSave
{
    public function handle(): void
    {
        $this->deletePreviousCriterionIfItExists();

        /** @var $criterionValue CriterionValue */
        $criterionValue = $this->report->criteria()->create(['criterion_uuid' => $this->criterionDTO->uuid]);

        $criterionValue->addMedia($this->criterionDTO->value)->toMediaCollection(CriterionValue::$nameOfMediaCollection);
    }
}
