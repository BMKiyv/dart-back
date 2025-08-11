<?php

namespace App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\Hotel;

use Spatie\QueryBuilder\AllowedFilter;
use App\Modules\Core\UseCases\Table\Filters\BaseFiltersConfiguration;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\Hotel\ComplexFilters\FilterTheCapacityOfConferenceHalls;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\Hotel\ComplexFilters\FilterTheNumberOfConferenceHalls;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\Hotel\FilterState;

final class FiltersConfigurationForHotel extends BaseFiltersConfiguration
{
    public function get(): array
    {
        return [
            AllowedFilter::custom('number_of_employees', $this->range(), 'total_number_of_service_personnel'),
            AllowedFilter::custom('date_of_state_registration', $this->datePicker()),
            AllowedFilter::custom('hotel_star_category', $this->range(), 'star_category'),
            AllowedFilter::custom('hotel_total_beds_quantity', $this->range(), 'total_beds_quantity'),
            AllowedFilter::custom('hotel_total_sum_number_rooms', $this->range(), 'total_sum_number_rooms'),
            AllowedFilter::custom('hotel_number_of_conference_halls', new FilterTheNumberOfConferenceHalls),
            AllowedFilter::custom('hotel_capacity_of_conference_halls', new FilterTheCapacityOfConferenceHalls),
            AllowedFilter::custom('location_state', new FilterState),
            AllowedFilter::custom('location_district', $this->select(), 'district_id'),
            AllowedFilter::custom('location_settlement', $this->select(), 'settlement_id'),
            AllowedFilter::custom('location_katottg', $this->select('settlement', 'katottg')),
        ];
    }
}
