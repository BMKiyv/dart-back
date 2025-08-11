<?php

namespace App\Modules\Hotel\Database\Seeders;

use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;
use App\Modules\Hotel\Models\Categorization\CategorizationSubgroup;
use App\Modules\Hotel\Models\Categorization\CategorizationGroup;
use App\Modules\Core\Database\Seeders\BaseSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

final class InitialDataForCategorizationRequestSeeders extends BaseSeeder
{
    protected string $moduleTitle = 'categorization_request';

    private CategorizationCriterion $currentCriterion;
    private CategorizationGroup $currentCategorizationGroup;
    private CategorizationSubgroup $currentCategorizationSubgroup;

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        CategorizationGroup::query()->delete();

        if(CategorizationCriterion::query()->exists()) {
            return;
        }

        $path = storage_path('app/initial_data/hotel.categorization_request.json');

        $rawData = json_decode(file_get_contents($path), true);

        DB::transaction(function () use ($rawData) {
            foreach ($rawData as $rawDataOfGroup) {
                $this->createGroup($rawDataOfGroup);

                $this->createSubgroups($rawDataOfGroup);

                $this->prepareRelationsOfCriteria($rawDataOfGroup);
            }
        });
    }

    private function createGroup(array $data): void
    {
        $this->currentCategorizationGroup = CategorizationGroup::create(Arr::only($data, ['uuid', 'title', 'order_position']));
    }

    private function createSubgroups(array $data): void
    {
        foreach ($data['subgroups'] as $subgroup) {
            $subgroup['group_uuid'] = $this->currentCategorizationGroup->getAttribute('uuid');

            $this->currentCategorizationSubgroup = CategorizationSubgroup::create(Arr::only($subgroup, ['uuid', 'title', 'order_position', 'group_uuid', 'level']));

            $this->createCriterias($subgroup);
        }
    }

    private function createCriterias(array $data): void
    {
        foreach ($data['criterias'] as $criterion) {
            $criterion['subgroup_uuid'] = $this->currentCategorizationSubgroup->getAttribute('uuid');

            $this->currentCriterion = CategorizationCriterion::create(Arr::except($criterion, ['value', 'options','sum_of']));

            $this->prepareOptionsForCriterionWithTypeTheSelect($criterion['options']);
        }
    }

    private function prepareOptionsForCriterionWithTypeTheSelect(array $options): void
    {
        foreach ($options as $option) {
            $this->currentCriterion->options()->create($option);
        }
    }

    private function prepareRelationsOfCriteria(array $group): void
    {
        foreach ($group['subgroups'] as $subgroup) {
            foreach ($subgroup['criterias'] as $criterion) {
                $relations = $criterion['sum_of'];
                if(! empty($relations)) {
                    $this->currentCriterion = CategorizationCriterion::find($criterion['uuid']);

                    foreach ($relations as $relation) {
                        $this->currentCriterion->relations()->create(['child_criterion_uuid' => $relation]);
                    }
                }
            }
        }
    }
}
