<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Filters;

use Spatie\QueryBuilder\AllowedFilter;
use App\Modules\Core\UseCases\Table\Filters\BaseFiltersConfiguration as FiltersConfiguration;

final class BaseFiltersConfiguration extends FiltersConfiguration
{
    public function get(): array
    {
        return [
            AllowedFilter::custom('created_at', $this->datePicker()),
            AllowedFilter::custom('updated_at', $this->datePicker()),
            AllowedFilter::custom('region', $this->select('region')),
        ];
    }
}
