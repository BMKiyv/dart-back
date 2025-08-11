<?php

namespace App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Table\Sorts\ComplexSorting;

use Spatie\QueryBuilder\Sorts\Sort;
use Illuminate\Database\Eloquent\Builder;

final class NameOfLegalEntitySorting implements Sort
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
            ->leftJoin('users_with_role_the_hotel', 'users_with_role_the_hotel.uuid', '=', 'hotel_categorization_applications.user_uuid')
            ->select('hotel_categorization_applications.*')
            ->orderBy('users_with_role_the_hotel.name_of_legal_entity', $descending ? 'desc' : 'asc');
    }
}
