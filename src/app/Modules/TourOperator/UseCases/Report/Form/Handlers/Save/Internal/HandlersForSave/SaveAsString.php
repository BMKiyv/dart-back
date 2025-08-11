<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Save\Internal\HandlersForSave;

final class SaveAsString extends BaseHandlerForSave
{
    public function handle(): void
    {
        $this->deletePreviousCriterionIfItExists();

        $this->report->criteria()->create([
            'criterion_uuid' => $this->criterionDTO->uuid,
            'value' => $this->criterionDTO->value,
        ]);
    }
}
