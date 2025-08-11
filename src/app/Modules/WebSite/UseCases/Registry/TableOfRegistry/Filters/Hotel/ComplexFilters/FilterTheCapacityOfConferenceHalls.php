<?php

namespace App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\Hotel\ComplexFilters;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Exceptions\InvalidFilterValue;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\BaseFilter;

final class FilterTheCapacityOfConferenceHalls extends BaseFilter
{
    /**
     * @param  Builder   $query
     * @param  integer[] $inputData
     * @param  string    $property
     *
     * @throws InvalidFilterValue
     */
    public function __invoke(Builder $query, $inputData, string $property)
    {
        if(is_string($inputData)) {
            $inputData = [$inputData];
        }

        try {
            foreach ($inputData as $rangeOfCapacity) {
                $query->whereHas('conferenceHalls', function (Builder $builder) use ($rangeOfCapacity) {
                    $rangeOfCapacity = explode('-', $rangeOfCapacity);
                    if($rangeOfCapacity[0] !== 'infinity') {
                        $builder->where('hall_capacity', '>=', $rangeOfCapacity[0]);
                    }

                    if($rangeOfCapacity[1] !== 'infinity') {
                        $builder->where('hall_capacity', '<=', $rangeOfCapacity[1]);
                    }
                });
            }
        } catch (\Exception $exception) {
            throw InvalidFilterValue::make($property);
        }
    }

    public function getTitle(): string
    {
        return 'hotel_capacity_of_conference_halls';
    }
}
