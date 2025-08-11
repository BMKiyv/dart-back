<?php

namespace App\Modules\Core\Spatie\QueryBuilder\Filter;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Exceptions\InvalidFilterValue;

class FilterRange extends Filter
{
    /**
     * @param  Builder  $query
     * @param  array    $values
     * @param  string   $property
     * @throws InvalidFilterValue
     */
    public function __invoke(Builder $query, $values, string $property): void
    {
        $this->check($values);

        if($values[0] !== 'infinity') {
            $query->where($property, '>=', $values[0]);
        }

        if($values[1] !== 'infinity') {
            $query->where($property, '<=', $values[1]);
        }
    }

    public function getTitle(): string
    {
        return 'range';
    }

    /**
     * @param array|string $values
     *
     * @throws InvalidFilterValue
     */
    private function check($values): void
    {
        if(! is_array($values)) {
            throw InvalidFilterValue::make($values);
        }

        foreach ($values as $value) {
            if(strlen($value) > 9) {
                throw InvalidFilterValue::make($value);
            }
        }
    }
}
