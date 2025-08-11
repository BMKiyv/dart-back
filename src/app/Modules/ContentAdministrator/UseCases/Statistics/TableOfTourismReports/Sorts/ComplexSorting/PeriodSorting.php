<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TableOfTourismReports\Sorts\ComplexSorting;;

use Spatie\QueryBuilder\Sorts\Sort;
use Illuminate\Database\Eloquent\Builder;

final class PeriodSorting implements Sort
{
    /**
     *
     * @param  Builder  $query
     * @param  bool     $descending
     * @param  string   $property
     *
     * @return Builder
     */
    public function __invoke(Builder $query, $descending, string $property) : Builder
    {
        return $query
            ->orderBy('from_date', $descending ? 'desc' : 'asc');
    }
}
