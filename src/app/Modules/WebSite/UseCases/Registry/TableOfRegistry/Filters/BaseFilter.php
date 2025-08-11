<?php

namespace App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters;

use Spatie\QueryBuilder\Exceptions\InvalidFilterValue;
use App\Modules\Core\Spatie\QueryBuilder\Filter\Filter;

abstract class BaseFilter extends Filter
{
    /**
     * @param $range
     *
     * @throws InvalidFilterValue
     */
    protected function checkInputDataForFilterTheRange($range): void
    {
        if(! is_array($range)) {
            throw InvalidFilterValue::make($range);
        }

        foreach ($range as $value) {
            if(strlen($value) > 9) {
                throw InvalidFilterValue::make($value);
            }
        }
    }
}
