<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Sorts;

use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            'id',
            'name',
            'number_of_tourists',
            'growth_percentage',
            'number_of_tourists_in_percent',
        ];
    }
}
