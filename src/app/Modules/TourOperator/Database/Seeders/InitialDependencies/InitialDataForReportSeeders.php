<?php

namespace App\Modules\TourOperator\Database\Seeders\InitialDependencies;

use App\Modules\TourOperator\Models\Report\ReportCriterion;
use App\Modules\TourOperator\Models\Report\ReportSubgroup;
use App\Modules\TourOperator\Models\Report\ReportGroup;
use App\Modules\Core\Database\Seeders\BaseSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

final class InitialDataForReportSeeders extends BaseSeeder
{
    protected string $moduleTitle = 'tour_operator_report';

    private ReportCriterion $currentCriterion;
    private ReportGroup $currentReportGroup;
    private ReportSubgroup $currentReportSubgroup;

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        if (ReportCriterion::query()->exists()) {
            return;
        }

        $path = storage_path('app/initial_data/touroperator.report.json');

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
        $this->currentReportGroup = ReportGroup::create(Arr::only($data, ['uuid', 'title', 'order_position']));
    }

    private function createSubgroups(array $data): void
    {
        foreach ($data['subgroups'] as $subgroup) {
            $subgroup['group_uuid'] = $this->currentReportGroup->getAttribute('uuid');

            $this->currentReportSubgroup = ReportSubgroup::create(Arr::only($subgroup, ['uuid', 'title', 'level', 'group_uuid', 'order_position']));

            $this->createCriterias($subgroup);
        }
    }

    private function createCriterias(array $data): void
    {
        foreach ($data['criterias'] as $criterion) {
            $criterion['subgroup_uuid'] = $this->currentReportSubgroup->getAttribute('uuid');

            $this->currentCriterion = ReportCriterion::create(Arr::except($criterion, ['value', 'sum_of', 'options']));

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
                    $this->currentCriterion = ReportCriterion::find($criterion['uuid']);

                    foreach ($relations as $relation) {
                        $this->currentCriterion->relations()->create(['child_criterion_uuid' => $relation]);
                    }
                }
            }
        }
    }
}
