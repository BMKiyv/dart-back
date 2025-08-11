<?php

namespace App\Modules\AccessAdministrator\UseCases\Hotel\TableOfHotels\Sorts;

use App\Modules\AccessAdministrator\UseCases\Hotel\TableOfHotels\Sorts\ComplexSorting\SettlementSorting;
use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;
use Spatie\QueryBuilder\AllowedSort;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            "title",
            "code_main",
            "settlement",
//            AllowedSort::custom('settlement', new SettlementSorting),
            "name_of_legal_entity",
            "mail_address",
            "date_of_state_registration",
            "is_active",
            "notes",
        ];
    }
}
