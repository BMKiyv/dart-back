<?php

namespace App\Modules\Hotel\Database\Seeders;

use App\Modules\Authorization\Models\User;
use App\Modules\Authorization\Models\UserAuthorizationByECP;
use App\Modules\Core\Models\GEO\Settlement;
use App\Modules\Core\Models\GEO\State;
use App\Modules\Hotel\Models\Hotel;
use App\Modules\Hotel\Models\HotelCertificate;
use App\Modules\Registry\UseCases\Registry\RegistryService;
use App\Modules\Registry\DTO\AddSTDInRegistryDTO;
use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\Registry\Models\Registry;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class HotelsSeeder extends BaseSeeder
{
    protected string $moduleTitle = 'hotel';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Hotel::query()->truncate();

        if (Hotel::query()->where('title', 'Готельний комплекс "Місто" ("MISTO")')->exists()) {
            return;
        }

        DB::transaction(function () {
            $progressBar = $this->command->getOutput()->createProgressBar(177);

            $progressBar->start();

            $path = storage_path('app/initial_data/hotels_latest.csv');

            $file = fopen($path, 'r');
            fgetcsv($file, 0);
            $headers = fgetcsv($file, 0);

            while (($line = fgetcsv($file, 0)) !== false) {
                try {
                    $line = array_combine($headers, $line);

                    $data = $this->prepareGEO($line);
                    $data = array_merge($data, $this->prepareNames($line));
                    $data = array_merge($data, $this->prepareStarCategory($line));

                    $data['code_main'] = trim($line['Код ЄДРПОУ']);
                    $data['number_of_single_rooms'] = $line['Кількість номерів'];
                    $data['total_beds_quantity'] = $line['Кількість ліжко-місць'];
                    $data['notes'] = 'valid_certificate';//$line['Примітки'];
                    $data['activity_kinds'] = "55.10";
                    $data['subject_status'] = 1;
                    $data['subject_status_description'] = "зареєстровано";
                    $data['is_registered'] = true;

                    $hotel = Hotel::query()
                                  ->where('title', $data['title'])
                                  ->where('name_of_legal_entity', $data['name_of_legal_entity'])
                                  ->first();

                    if ($hotel) {
                        $hotel->update($data);

                        continue;
                    }

                    DB::transaction(function () use ($data, $line) {
                        $hotel = Hotel::create($data);

                        HotelCertificate::create($this->prepareCertificate($hotel, $line));

                        $newSTD = AddSTDInRegistryDTO::fromArray([
                            'uuid' => $hotel->getAttribute('uuid'),
                            'type' => Registry::TYPE_STD_HOTEL,
                        ]);

                        (new RegistryService)->addSTD($newSTD);

                        if (!empty($data['code_main'])) {
                            $user = User::create([
                                'role_uuid' => $hotel->getAttribute('uuid'),
                                'email' => $hotel->getAttribute('uuid'). '@etr.gov.ua',
                                'password' => bcrypt(Str::random()),
                                'role' => User::ROLE_THE_HOTEL,
                                'is_activate_authorization_by_ecp' => true,
                                'is_has_ecp' => true,
                                'is_active' => true,
                            ]);

                            UserAuthorizationByECP::create([
                                'user_uuid' => $user->getKey(),
                                'key' => $data['code_main'],
                            ]);
                        }
                    });
                } catch (\ErrorException $exception) {
                    dd($exception);
                    \Log::error($exception->getMessage());
                }

                $progressBar->advance();
            }

            fclose($file);

            $progressBar->finish();

            $this->command->line('');
        });
    }

    private function prepareGEO($baseDataOfHotel): array
    {
        $rawSettlement = trim(Arr::first(explode(',', $baseDataOfHotel['Населений пункт, область'])));
        $rawSettlement = preg_replace("/м\.(\S)/", "м. $1", $rawSettlement);
        $settlement = Settlement::query()->whereRaw("LOWER(public_name) ILIKE '%' || LOWER('$rawSettlement') || '%'")->first();

        if ($settlement) {
            $baseDataOfHotel = $this->prepareGEOFullDataOfHotel($settlement, $baseDataOfHotel);
        } else {
            $rawState = $rawSettlement;
            $state = State::query()->whereRaw("LOWER(public_name) ILIKE '%' || LOWER('$rawState') || '%'")->first();
            if ($state) {
                $baseDataOfHotel['state_id'] = $state->getAttribute('id');
            }
        }

        return Arr::only($baseDataOfHotel, (new Hotel())->getFillable());
    }

    private function prepareGEOFullDataOfHotel(Settlement $settlement, array $rawDataOfHotel): array
    {
        $rawDataOfHotel['settlement_id'] = $settlement->getAttribute('id');

        if ($district = $settlement->getRelationValue('district')) {
            $rawDataOfHotel['district_id'] = $district->getAttribute('id');

            if ($state = $district->getRelationValue('state')) {
                $rawDataOfHotel['state_id'] = $state->getAttribute('id');
            }
        }

        return $rawDataOfHotel;
    }

    private function extractDates($str): array
    {
        $patterns = [
            // YYYY-MM-DD
            '/\b\d{4}-\d{2}-\d{2}\b/',
            // DD-MM-YYYY
            '/\b\d{2}-\d{2}-\d{4}\b/',
            // MM/DD/YYYY
            '/\b\d{1,2}\/\d{1,2}\/\d{4}\b/',
            // DD/MM/YYYY
            '/\b\d{2}\/\d{2}\/\d{4}\b/',
            // YYYY.MM.DD
            '/\b\d{4}\.\d{2}\.\d{2}\b/',
            // DD.MM.YYYY
            '/\b\d{2}\.\d{2}\.\d{4}\b/',
            // MM.DD.YYYY
            '/\b\d{2}\.\d{2}\.\d{4}\b/'
        ];

        $dates = [];
        foreach ($patterns as $pattern) {
            if (preg_match_all($pattern, $str, $matches)) {
                $dates = array_merge($dates, $matches[0]);
            }
        }

        return $dates;
    }

    private function prepareStarCategory($baseDataOfHotel): array
    {
        $ratings = [
            "п’ять зірок" => 5,
            "чотири зірки" => 4,
            "три зірки" => 3,
            "одна зірка"  => 1,
            "*** (три зірки)" => 3,
            "***** (п’ять зірок)" => 5,
            "**** чотири зірки" => 4,
            "**** (чотири зірки)" => 4,
            "** (дві зірки)" => 2,
            "***** (п'ять зірок)" => 5,
            "* (одна зірка)" => 1,
            "***** ( п'ять зірок)" => 5,
            "3*" => 3,
            "4*" => 4,
            "2*" => 2,
            "5*" => 5,
            "1*" => 1,
        ];

        $baseDataOfHotel['star_category'] = $ratings[$baseDataOfHotel['Встановлена категорія']] ?? null;

        return Arr::only($baseDataOfHotel, (new Hotel)->getFillable());
    }

    private function prepareNames($baseDataOfHotel): array
    {
        $rawName = $baseDataOfHotel['Назва об’єкта туристичної інфраструктури, якому видано свідоцтво (із обов’язковим зазначенням поштової адреси)'];
        if (preg_match('/^(.*?)(ТОВ|ПрАТ|ДП|ПП|МПП|ТзОВ|Українсько-Англійське)(.*?)(?=\s*ТОВ|\s*ПрАТ|\s*ДП|\s*ПП|\s*ТзОВ|\s*Українсько-Англійське|$)/iu', $rawName, $matches)) {
            $hotelName = trim($matches[1], ' ,');
            $legalEntity = trim($matches[2] . $matches[3], ' ,');

            $baseDataOfHotel['title'] = $hotelName;
            $baseDataOfHotel['name_of_legal_entity'] = $legalEntity;
        } else {
            $baseDataOfHotel['title'] = $rawName;
            $baseDataOfHotel['name_of_legal_entity'] = $rawName;
        }

        $baseDataOfHotel['head_full_name'] = $baseDataOfHotel['name_of_legal_entity'];

        return Arr::only($baseDataOfHotel, (new Hotel)->getFillable());
    }

    private function prepareCertificate(Hotel $hotel, $baseDataOfHotel): array
    {
        $baseDataOfHotel['hotel_uuid'] = $hotel->getAttribute('uuid');

        $certificate = explode(' ', $baseDataOfHotel['Серія та номер свідоцтва']);

        $baseDataOfHotel['certificate_series'] = Arr::first($certificate);
        unset($certificate[0]);

        $baseDataOfHotel['certificate_number'] = preg_replace("/\D/", "", implode(' ', $certificate));
        $baseDataOfHotel['registered_number'] = $baseDataOfHotel['№ п/п'];

        $baseDataOfHotel['certificate_validity'] = $baseDataOfHotel['Строк дії свідоцтва'];

        list($baseDataOfHotel['certificate_term_start'], $baseDataOfHotel['certificate_term_end']) = $this->extractDates($baseDataOfHotel['Термін дії свідоцтва']);

        return Arr::only($baseDataOfHotel, (new HotelCertificate())->getFillable());
    }
}
