<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\HandlersForSave;

final class SaveAsFilterSelect extends BaseHandlerForSave
{
    public function handle(): void
    {
        $this->deletePreviousCriterionIfItExists();

        /** @value CriterionValue $criterionValue */
        $criterionValue = $this->report->criteria()->create(['criterion_uuid' => $this->criterionDTO->uuid]);

        foreach ($this->criterionDTO->value as $optionUUID) {
            $criterionValue->optionsFromSelect()->create(['criterion_select_option_uuid' => $optionUUID]);
        }
    }
}
