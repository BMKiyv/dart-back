<?php

namespace App\Modules\WebSite\UseCases\ResearchFile\Table\Filters;

use Spatie\QueryBuilder\AllowedFilter;
use App\Modules\Core\UseCases\Table\Filters\BaseFiltersConfiguration;

final class FiltersConfiguration extends BaseFiltersConfiguration
{
    public function get(): array
    {
        return [
            AllowedFilter::custom('type', $this->select(), 'type'),
            AllowedFilter::custom('created_at', $this->datePicker()),
            AllowedFilter::custom('updated_at', $this->datePicker()),
        ];
    }
}
