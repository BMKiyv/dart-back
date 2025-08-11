<?php

namespace App\Modules\TourOperator\Database\Seeders;

use App\Modules\Authorization\Models\User;
use App\Modules\Authorization\Models\UserAuthorizationByECP;
use App\Modules\Core\Models\GEO\Settlement;
use App\Modules\Core\Models\GEO\State;
use App\Modules\Registry\UseCases\Registry\RegistryService;
use App\Modules\Registry\DTO\AddSTDInRegistryDTO;
use App\Modules\TourOperator\Models\TourOperator;
use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\Registry\Models\Registry;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final class TourOperatorsSeeder extends BaseSeeder
{
    protected string $moduleTitle = 'tour_operator';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (TourOperator::query()->where('name_of_insurance', 'ТОВ ""ДЖЕЗВА МАЙС БЮРО"" (ТОВ ""ДЖЕЗВА"")')->exists()) {
            return;
        }

        DB::transaction(function () {
            $progressBar = $this->command->getOutput()->createProgressBar(2589);

            $progressBar->start();

            $path = storage_path('app/initial_data/touroperators.csv');

            $file = fopen($path, 'r');
            fgetcsv($file, 0);
            $headers = fgetcsv($file, 0);

            while (($line = fgetcsv($file, 0)) !== false) {
                try {
                    $line = array_combine($headers, $line);

                    $data = $this->prepareGEO($line);
                    $data['head_full_name'] = $line['Керівник'];
                    $data['name_of_legal_entity'] = $line['Керівник'];
                    $data['license_number'] = $line['Номер ліцензійної справи'];
                    $data['financial_support_of_the_tour_operator'] = $line['Назва установи яка видала фін.забезпечення'];
                    $data['code_main'] = $line['КОД'];
                    $data['street'] = $line['Місце провадження діяльності'];
                    if ($line['E-mail'] or $line['E-mail'] != '') {
                        $data['mail_address'] = $line['E-mail'] ?? null;
                    }
                    $data['name_of_insurance'] = $line['Ліцензіат'];

                    $data['financial_support_guarantee_amount'] = $line['Сума фін.забезпечення'];
                    $data['financial_support_guarantee_expiry_date'] = $line['Строк дії гарантії'];

                    $data = array_map(function ($item) {
                        return trim($item);
                    }, $data);

                    $expiryDates = $this->extractDates($data['financial_support_guarantee_expiry_date']);

                    try {
                        $data['financial_support_guarantee_expiry_date'] = Carbon::parse(Arr::last($expiryDates))->format('Y-m-d');
                    } catch (\Exception $exception) {
                        $data['financial_support_guarantee_expiry_date'] = null;
                    }

                    $tourOperator = TourOperator::query()
                                                ->where('name_of_insurance', $data['name_of_insurance'])
                                                ->when($line['E-mail'], function ($builder) use ($line) {
                                                    $builder->orWhere('mail_address', $line['E-mail']);
                                                })
                                                ->first();

                    if ($tourOperator) {
                        $tourOperator->update($data);

                        continue;
                    }

                    $tourOperator = TourOperator::create($data);

                    $tourOperator = $this->prepareTypeOfActivity($tourOperator, $line['Вид господарської діяльності']);

                    $newSTD = AddSTDInRegistryDTO::fromArray([
                        'uuid' => $tourOperator->getAttribute('uuid'),
                        'type' => Registry::TYPE_STD_TOUR_OPERATOR,
                    ]);

                    (new RegistryService)->addSTD($newSTD);

                    if ($line['E-mail'] or $line['E-mail'] != '') {
                        $user = User::create([
                            'role_uuid' => $tourOperator->getAttribute('uuid'),
                            'email' => $data['mail_address'],
                            'password' => null,
                            'role' => User::ROLE_THE_TOUR_OPERATOR,
                            'is_activate_authorization_by_ecp' => true,
                            'is_has_ecp' => true,
                            'is_active' => true,
                        ]);

                        UserAuthorizationByECP::create([
                            'user_uuid' => $user->getKey(),
                            'key' => $data['code_main'],
                        ]);
                    }
                } catch (\ErrorException $exception) {
                 \Log::error($exception->getMessage());
                }

                $progressBar->advance();
            }

            fclose($file);

            $progressBar->finish();

            $this->command->line('');
        });
    }

    private function prepareTypeOfActivity(TourOperator $tourOperator, string $typeOfActivity): TourOperator
    {
        $rawActivity = strtolower($typeOfActivity);

        if (strpos($rawActivity, 'внутрішній')) {
            $tourOperator->typeOfActivity()->attach(['uuid' => 'e37a8118-7589-4f48-b451-4db1757fc278']);
        }

        if (strpos($rawActivity, 'вїзний') or strpos($rawActivity, "в'їзний")) {
            $tourOperator->typeOfActivity()->attach(['uuid' => '40f119a3-9fcb-4097-85ec-102285791fbd']);
        }

        if (strpos($rawActivity, 'вїзний') or strpos($rawActivity, "виїзний")) {
            $tourOperator->typeOfActivity()->attach(['uuid' => '34baee8c-2a46-448c-b34f-e3becd2a7dc8']);
        }

        return $tourOperator;
    }

    private function prepareGEO($baseDataOfHotel): array
    {
        if ($baseDataOfHotel['Область'] === 'М.КИЇВ' or $baseDataOfHotel['Область'] === 'м. Київ' or $baseDataOfHotel['Область'] === 'М. КИЇВ' or $baseDataOfHotel['Область'] === 'Київська') {
            $baseDataOfHotel['settlement_id'] = '31647';
        } elseif ($baseDataOfHotel['Область'] === 'Я АВТОНОМНА РЕСПУБЛІКА КРИ' or $baseDataOfHotel['Область'] === 'АВТОНОМНА РЕСПУБЛІКА КРИМ' or $baseDataOfHotel['Область'] === ' АВТОНОМНА РЕСПУБЛІКА КРИМ' or $baseDataOfHotel['Область'] === 'Я АВТОНОМНА РЕСПУБЛІКА КРИМ') {
            $baseDataOfHotel['state_id'] = 2;
        } elseif ($baseDataOfHotel['Область']) {
            $rawState = trim(str_replace('ОБЛАСТЬ', '', $baseDataOfHotel['Область']));

            $settlement = Settlement::query()->whereRaw("LOWER(name) ILIKE '%' || LOWER('$rawState') || '%'")->first();

            if ($settlement) {
                $baseDataOfHotel = $this->prepareGEOFullDataOfHotel($settlement, $baseDataOfHotel);
            } else {
                $state = State::query()->whereRaw("LOWER(name) ILIKE '%' || LOWER('$rawState') || '%'")->first();

                if ($state) {
                    $baseDataOfHotel['state_id'] = $state->getKey();
                }
            }
        }

        return Arr::only($baseDataOfHotel, (new TourOperator)->getFillable());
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
}
