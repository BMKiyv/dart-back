<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TableOfTourismReports\Sorts;

use App\Modules\ContentAdministrator\UseCases\Statistics\TableOfTourismReports\Sorts\ComplexSorting\PeriodSorting;
use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;
use Spatie\QueryBuilder\AllowedSort;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            "uuid",
            "type",
            AllowedSort::custom('period', new PeriodSorting),
            "created_at",
            "updated_at",
        ];
    }
}
