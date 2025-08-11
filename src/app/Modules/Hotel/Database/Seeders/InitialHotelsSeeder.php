<?php

namespace App\Modules\Hotel\Database\Seeders;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use App\Modules\Hotel\Models\Hotel;
use App\Modules\Registry\Models\Registry;
use App\Modules\Core\Models\GEO\Settlement;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\Registry\DTO\AddSTDInRegistryDTO;
use App\Modules\Authorization\UseCases\STD\GenerateQRCode;
use App\Modules\Registry\UseCases\Registry\RegistryService;

//todo Срака господня
final class InitialHotelsSeeder extends BaseSeeder
{
    protected string $moduleTitle = 'hotel';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(Hotel::query()->where('title', 'Готель Княжа Гора')->exists()) {
            return;
        }

        $path = storage_path('app/initial_data/hotels.json');

        $rawData = json_decode(file_get_contents($path), true);

        DB::transaction(function () use ($rawData) {
            $progressBar = $this->command->getOutput()->createProgressBar(count($rawData));

            $progressBar->start();
            foreach ($rawData as $rawDataOfHotel) {
                $this->createHotel($this->prepareDataOfHotel($rawDataOfHotel));

                $progressBar->advance();
            }
            $progressBar->finish();

            $this->command->line('');
        });

    }

    private function createHotel(array $rawDataOfHotel): void
    {
        $this->findSettlement($rawDataOfHotel);

        $hotel = Hotel::create(Arr::except($rawDataOfHotel, 'certificate_history'));

        (new GenerateQRCode($hotel))->handle();

        $hotel->certificateHistory()->create($rawDataOfHotel['certificate_history']);

        $this->createModelTheUser($hotel->uuid);

        $this->saveHotelInRegistry($hotel);
    }

    private function createModelTheUser(string $role_uuid): void
    {
        User::create(
            [
                'role_uuid' => $role_uuid,
                'role' => 'hotel',
                'is_active' => false,
            ],
        );
    }

    public function saveHotelInRegistry(Hotel $hotel): void
    {
        $newSTD = AddSTDInRegistryDTO::fromArray([
            'uuid' => $hotel->getAttribute('uuid'),
            'type' => Registry::TYPE_STD_HOTEL,
        ]);

        (new RegistryService)->addSTD($newSTD);
    }

    private function prepareDataOfHotel(array $rawDataOfHotel): array
    {
        $rawDataOfHotel = $this->prepareStreet($rawDataOfHotel);
        $rawDataOfHotel = $this->findSettlement($rawDataOfHotel);

        unset($rawDataOfHotel['number']);
        unset($rawDataOfHotel['notes']);

        foreach ($rawDataOfHotel as $key => $value) {
            if($value === 'null') {
                $rawDataOfHotel[$key] = null;
            } else {
                $rawDataOfHotel[$key] = trim($value);
            }
        }

        $rawDataOfHotel['certificate_history'] = [
            'title' => $rawDataOfHotel['title'],
            'certificate_series' => $rawDataOfHotel['certificate_series'],
            'certificate_number' => $rawDataOfHotel['certificate_number'],
            'certificate_term_start' => Carbon::parse($rawDataOfHotel['certificate_term_start']),
            'certificate_term_end' => Carbon::parse($rawDataOfHotel['certificate_term_end']),
            'certificate_validity' => $rawDataOfHotel['certificate_validity'],
        ];
        unset($rawDataOfHotel['certificate_series']);
        unset($rawDataOfHotel['certificate_number']);
        unset($rawDataOfHotel['certificate_term_start']);
        unset($rawDataOfHotel['certificate_term_end']);
        unset($rawDataOfHotel['certificate_validity']);

        return $rawDataOfHotel;
    }

    private function prepareStreet(array $rawDataOfHotel): array {
        $rawDataOfFieldTheAddress = explode(',', $rawDataOfHotel['address']);

        foreach ($rawDataOfFieldTheAddress as $key => $randomValue) {
            if (
                str_contains($randomValue, 'вул.')
                or str_contains($randomValue, 'пр.')
                or str_contains($randomValue, 'пл.')
                or str_contains($randomValue, 'площа')
                or str_contains($randomValue, 'уч.')
                or str_contains($randomValue, 'участок')
                or str_contains($randomValue, 'вулиця')
                or str_contains($randomValue, 'проспект')
                or str_contains($randomValue, 'просп.')
                or str_contains($randomValue, 'пров.')
                or str_contains($randomValue, 'масив')
                or str_contains($randomValue, 'бульв.')
                or str_contains($randomValue, 'бульвар')
            ) {
                $rawDataOfHotel['street'] = trim($randomValue);
                @$rawDataOfHotel['building_number'] = trim($rawDataOfFieldTheAddress[$key + 1]);
            }
        }

        return $rawDataOfHotel;
    }

    private function findSettlement(array $rawDataOfHotel): array
    {
        $rawDataOfFieldTheAddress = explode(',', $rawDataOfHotel['address']);

        foreach ($rawDataOfFieldTheAddress as $randomValue) {
            if (
                str_contains($randomValue, 'місто')
                or str_contains($randomValue, 'село')
                or str_contains($randomValue, 'селище')
                or str_contains($randomValue, 'смт')
                or str_contains($randomValue, 'М.')
                or str_contains($randomValue, 'м.')
                or str_contains($randomValue, 'с.')
                or str_contains($randomValue, 'C.')
            ) {
                $search = ['місто', 'село', 'селище', 'М.', 'м.', 'с.', 'C.', 'смт'];
                $rawSettlement = trim(str_replace($search, '', $randomValue));

                if(isset($rawDataOfHotel['settlement_id'])) {
                    $settlement = Settlement::query()->where('id', $rawDataOfHotel['settlement_id'])->first();
                } else {
                    $settlement = Settlement::query()->where('name', 'like', "%$rawSettlement%")->first();
                }

                if($settlement) {
                    $rawDataOfHotel = $this->prepareGEODataOfHotel($settlement, $rawDataOfHotel);
                }
            }
        }

        return $rawDataOfHotel;
    }

    private function prepareGEODataOfHotel(Settlement $settlement, array $rawDataOfHotel): array
    {
        $rawDataOfHotel['settlement_id'] = $settlement->getAttribute('id');

        if($district = $settlement->getRelationValue('district')) {
            $rawDataOfHotel['district_id'] = $district->getAttribute('id');

            if($state = $district->getRelationValue('state')) {
                $rawDataOfHotel['state_id'] = $state->getAttribute('id');
            }
        }

        return $rawDataOfHotel;
    }
}
