<?php

namespace App\Modules\AccessAdministrator\UseCases\TourOperator\TableOfTourOperators\Sorts;

use App\Modules\AccessAdministrator\UseCases\TourOperator\TableOfTourOperators\Sorts\ComplexSorting\TypeOfActivitySorting;
use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;
use Spatie\QueryBuilder\AllowedSort;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            "name_of_legal_entity",
            "mail_address",
            "code_main",
            "date_of_state_registration",
            AllowedSort::custom('type_of_activity', new TypeOfActivitySorting)
        ];
    }
}
