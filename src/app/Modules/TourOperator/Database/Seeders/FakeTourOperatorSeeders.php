<?php

namespace App\Modules\TourOperator\Database\Seeders;

use App\Modules\Registry\UseCases\Registry\RegistryService;
use App\Modules\Registry\DTO\AddSTDInRegistryDTO;
use App\Modules\TourOperator\Models\TourOperator;
use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\Registry\Models\Registry;
use Illuminate\Support\Arr;

final class FakeTourOperatorSeeders extends BaseSeeder
{
    protected string $moduleTitle = 'fake_tour_operator';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(TourOperator::query()->where('uuid', $this->data['uuid'])->exists()) {
            return;
        }

        $tourOperator = $this->createModelTheTourOperator();

        $newSTD = AddSTDInRegistryDTO::fromArray([
            'uuid' => $tourOperator->getAttribute('uuid'),
            'type' => Registry::TYPE_STD_TOUR_OPERATOR,
        ]);

        (new RegistryService)->addSTD($newSTD);
    }

    private function createModelTheTourOperator(): TourOperator
    {
        $baseDataOfHotel = Arr::except($this->data, ['type_of_activity', 'availability_information']);
        $modelTheTourOperator = TourOperator::create($baseDataOfHotel);
        $modelTheTourOperator->typeOfActivity()->attach(['uuid' => $this->data['type_of_activity'][0]]);
        $modelTheTourOperator->typeOfActivity()->attach(['uuid' => $this->data['type_of_activity'][1]]);
        $modelTheTourOperator->availabilityInformation()->attach(['uuid' => $this->data['availability_information']]);

        return $modelTheTourOperator;
    }
}
