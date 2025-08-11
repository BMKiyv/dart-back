<?php

namespace App\Modules\AccessAdministrator\UseCases\EventLog\TableOfEventLog\Filters;

use Spatie\QueryBuilder\AllowedFilter;
use App\Modules\Core\UseCases\Table\Filters\BaseFiltersConfiguration;

final class FiltersConfiguration extends BaseFiltersConfiguration
{
    public function get(): array
    {
        return [
            AllowedFilter::custom('date_time', $this->datePicker()),
            AllowedFilter::custom('action', $this->select(), null, '&&&'),
        ];
    }
}
