<?php

namespace App\Modules\DeputyPresidingCommissioner\UseCases\TourOperator\Report\Table\Filters;

use Spatie\QueryBuilder\AllowedFilter;
use App\Modules\Core\UseCases\Table\Filters\BaseFiltersConfiguration;

final class FiltersConfiguration extends BaseFiltersConfiguration
{
    public function get(): array
    {
        return [
            AllowedFilter::custom('created_at', $this->datePicker()),
            AllowedFilter::custom('updated_at', $this->datePicker()),
            AllowedFilter::custom('signed_at', $this->datePicker()),
        ];
    }
}
