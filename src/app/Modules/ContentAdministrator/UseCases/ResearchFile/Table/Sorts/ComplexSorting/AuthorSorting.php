<?php

namespace App\Modules\ContentAdministrator\UseCases\ResearchFile\Table\Sorts\ComplexSorting;

use Spatie\QueryBuilder\Sorts\Sort;
use Illuminate\Database\Eloquent\Builder;

final class AuthorSorting implements Sort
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
            ->leftJoin('users_with_role_the_content_administrator', 'users_with_role_the_content_administrator.uuid', '=', 'presentations.author_uuid')
            ->select('presentations.*')
            ->orderBy('users_with_role_the_content_administrator.full_name', $descending ? 'desc' : 'asc');
    }
}
