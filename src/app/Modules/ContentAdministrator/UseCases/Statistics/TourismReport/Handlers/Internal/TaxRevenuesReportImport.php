<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal;

use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Carbon;

final class TaxRevenuesReportImport implements WithHeadingRow, WithMapping
{
    public function map($row): array
    {
        $keys = array_keys($row);

        return [
            'state_katottg' => $row[$keys[0]],
            'types_tourism_activity_id' => (int) $row[$keys[1]],
            'taxpayer_type_id' => $row[$keys[2]] != '' ? (int) $row[$keys[2]] : null,
            'taxpayers_paid_count' => (int) $row[$keys[3]],
            'sum' => (float) $row[$keys[4]],
            'date_of_receipt' => Carbon::parse($row[$keys[5]])->format('Y-m-d'),//\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject(intval($row[$keys[5]]))->format('Y-m-d'),
        ];
    }
}
