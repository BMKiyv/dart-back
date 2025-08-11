<?php

namespace App\Modules\AccessAdministrator\UseCases\TourOperator\TableOfTourOperators\Sorts\ComplexSorting;

use Spatie\QueryBuilder\Sorts\Sort;
use Illuminate\Database\Eloquent\Builder;

final class TypeOfActivitySorting implements Sort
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
            ->leftJoin('tour_operator_tourist_activity_relation', 'tour_operator_tourist_activity_relation.tour_operator_uuid', '=', 'users_with_role_tour_operator.uuid')
            ->leftJoin('tour_operator_tourist_activity_options', 'tour_operator_tourist_activity_options.uuid', '=', 'tour_operator_tourist_activity_relation.tourist_activity_option_uuid')
            ->select('users_with_role_tour_operator.*')
            ->orderBy('tour_operator_tourist_activity_options.title', $descending ? 'desc' : 'asc');
    }
}
