<?php

namespace App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\TourOperator;

use Spatie\QueryBuilder\AllowedFilter;
use App\Modules\Core\UseCases\Table\Filters\BaseFiltersConfiguration;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\TourOperator\FilterState;

final class FiltersConfigurationForTourOperator extends BaseFiltersConfiguration
{
    public function get(): array
    {
        return [
            AllowedFilter::custom('date_of_state_registration', $this->datePicker()),
            AllowedFilter::custom('number_of_employees', $this->range(), 'total_average_employees'),
            AllowedFilter::custom('tour_operator_type_of_activity', $this->select('typeOfActivity', 'slug')),
            AllowedFilter::custom('location_state', new FilterState),
            AllowedFilter::custom('location_district', $this->select(), 'district_id'),
            AllowedFilter::custom('location_settlement', $this->select(), 'settlement_id'),
            AllowedFilter::custom('location_katottg', $this->select('settlement', 'katottg')),
        ];
    }
}
