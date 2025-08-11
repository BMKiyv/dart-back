<?php

namespace App\Modules\Hotel\Database\Seeders;

use App\Modules\Hotel\Models\Categorization\CategorizationRelationWithInternalModel;
use App\Modules\Core\Database\Seeders\BaseSeeder;

final class CategorizationRelationsWithInternalModelSeeders  extends BaseSeeder
{
    protected string $moduleTitle = 'hotel_categorization_criteria_relations_with_internal_model';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (CategorizationRelationWithInternalModel::query()->where('uuid', $this->data[0]['uuid'])->exists()) {
            return;
        }

        foreach ($this->data as $relation) {
            CategorizationRelationWithInternalModel::create($relation);
        }
    }
}
