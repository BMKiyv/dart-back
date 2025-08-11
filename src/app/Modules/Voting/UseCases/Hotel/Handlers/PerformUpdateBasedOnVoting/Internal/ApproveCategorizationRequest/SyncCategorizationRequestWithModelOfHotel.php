<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\PerformUpdateBasedOnVoting\Internal\ApproveCategorizationRequest;

use App\Modules\Hotel\Models\Hotel;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CategorizationRelationWithInternalModel;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class SyncCategorizationRequestWithModelOfHotel implements CaseHandler
{
    private Hotel $hotel;
    private CategorizationApplication $categorizationApplication;

    public function __construct(Hotel $hotel, CategorizationApplication $categorizationApplication)
    {
        $this->hotel = $hotel;
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): void
    {
        /** @var $relations  CategorizationRelationWithInternalModel[] */
        $relations = CategorizationRelationWithInternalModel::get();

        $newData = [];
        foreach ($relations as $relation) {
            $newData[$relation->getAttribute('column_name_from_hotel_model')] = $this->getValueOfCategorizationApplication($relation->getAttribute('criteria_uuid'));
        }

        $this->hotel->update($newData);
    }

    private function getValueOfCategorizationApplication(string $criterion_uuid)
    {
        return $this->categorizationApplication->criteria()->where('categorization_criterion_uuid', $criterion_uuid)->value('value');
    }
}
