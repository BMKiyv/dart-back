<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\ReceiveDataOfVoting\TableOfParticipants\Sorts\ComplexSorting;

use Spatie\QueryBuilder\Sorts\Sort;
use Illuminate\Database\Eloquent\Builder;

final class PositionSorting implements Sort
{
    /**
     *
     * @param Builder $query
     * @param bool $descending
     * @param string $property
     *
     * @return Builder
     */
    public function __invoke(Builder $query, $descending, string $property): Builder
    {
        $query->join('users', 'hotel_categorization_voting_participants.user_uuid', '=', 'users.role_uuid');
        $query->selectRaw('
            hotel_categorization_voting_participants.*,
            CASE
                WHEN users_with_role_commissioner.uuid IS NOT NULL then users_with_role_commissioner.position
                WHEN users_with_role_the_presiding_commissioner.uuid IS NOT NULL then users_with_role_the_presiding_commissioner.position
            ELSE NULL
            END AS position
        ');
        $query->leftJoin('users_with_role_commissioner', function ($join) {
            $join->on('users.role_uuid', '=', 'users_with_role_commissioner.uuid')
                ->where('role', '=', 'commissioner');
        });
        $query->leftJoin('users_with_role_the_presiding_commissioner', function ($join) {
            $join->on('users.role_uuid', '=', 'users_with_role_the_presiding_commissioner.uuid')
                ->where('role', '=', 'presiding_commissioner');
        });
        $query->orderBy('position', $descending ? 'desc' : 'asc');

        return $query;
    }
}
