<?php

namespace App\Modules\AccessAdministrator\UseCases\Hotel\TableOfHotels\Sorts\ComplexSorting;

use Spatie\QueryBuilder\Sorts\Sort;
use Illuminate\Database\Eloquent\Builder;

final class SettlementSorting implements Sort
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
            ->leftJoin('settlements', 'settlements.id', '=', 'users_with_role_the_hotel.settlement_id')
            ->select('users_with_role_the_hotel.*')
            ->orderBy('settlements.name', $descending ? 'desc' : 'asc');
    }
}
