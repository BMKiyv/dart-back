<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal;

use RuntimeException;
use App\Modules\Core\Models\GEO\Country;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

final class ReportImport implements WithHeadingRow, WithMapping
{
    public function map($row): array
    {
        $keys = array_keys($row);
        $countryID = Country::query()->where('name', $row[$keys[1]])->value('id');

        if(is_null($countryID)) {
             throw new RuntimeException('Country is not filled!');
        }

        return [
            'country_id' => $countryID,
            'number_of_tourists' => $row[$keys[2]] ?? 0,
        ];
    }
}
