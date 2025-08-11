<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\HandlersForSave;

final class SaveAsFilterSelect extends BaseHandlerForSave
{
    public function handle(): void
    {
        $this->deletePreviousCriterionIfItExists();

        /** @value CriterionValue $criterionValue */
        $criterionValue = $this->categorizationApplication->criteria()->create(['categorization_criterion_uuid' => $this->criterionDTO->uuid]);

        foreach ($this->criterionDTO->value as $optionUUID) {
            $criterionValue->optionsFromSelect()->create(['criterion_select_option_uuid' => $optionUUID]);
        }
    }
}
