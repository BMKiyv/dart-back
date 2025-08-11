<?php

namespace App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\Hotel\ComplexFilters;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Exceptions\InvalidFilterValue;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\BaseFilter;

final class FilterTheNumberOfConferenceHalls extends BaseFilter
{
    /**
     * @param  Builder   $query
     * @param  integer[] $range
     * @param  string    $property
     *
     * @throws InvalidFilterValue
     */
    public function __invoke(Builder $query, $range, string $property)
    {
        $this->checkInputDataForFilterTheRange($range);

        if($range[0] != 'infinity') {
            $query->has('conferenceHalls', '>=', $range[0]);
        }

        if($range[1] != 'infinity') {
            $query->has('conferenceHalls', '<=', $range[1]);
        }
    }

    public function getTitle(): string
    {
        return 'hotel_number_of_conference_halls';
    }
}
