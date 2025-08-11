<?php

namespace App\Modules\Hotel\Database\Seeders;

use App\Modules\Registry\UseCases\Registry\RegistryService;
use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\Registry\DTO\AddSTDInRegistryDTO;
use App\Modules\Registry\Models\Registry;
use App\Modules\Hotel\Models\Hotel;
use Illuminate\Support\Arr;

final class FakeHotelsSeeders extends BaseSeeder
{
    protected string $moduleTitle = 'fake_hotel';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(Hotel::query()->where('uuid', $this->data['uuid'])->exists()) {
            return;
        }

        $hotel = $this->createModelTheHotel();

        $newSTD = AddSTDInRegistryDTO::fromArray([
            'uuid' => $hotel->getAttribute('uuid'),
            'type' => Registry::TYPE_STD_HOTEL,
        ]);

        (new RegistryService)->addSTD($newSTD);
    }

    private function createModelTheHotel(): Hotel
    {
        $baseDataOfHotel = Arr::except($this->data, ['certificate_history', 'conference_halls']);
        $modelTheHotel = Hotel::create($baseDataOfHotel);
        foreach ($this->data['conference_halls'] as $hall) {
            $modelTheHotel->conferenceHalls()->create($hall);
        }
        $modelTheHotel->certificateHistory()->create($this->data['certificate_history']);

        return $modelTheHotel;
    }
}
