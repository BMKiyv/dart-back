<?php

namespace App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Sorts\ComplexSorting;

use Spatie\QueryBuilder\Sorts\Sort;
use Illuminate\Database\Eloquent\Builder;

final class FinancialSupportGuaranteeExpired implements Sort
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
        return $query->leftJoin('users_with_role_tour_operator', 'users_with_role_tour_operator.uuid', '=', 'registry.uuid')
                     ->orderByRaw("CASE WHEN registry.type = 'tour_operator' THEN
                                   CASE
                                       WHEN users_with_role_tour_operator.financial_support_guarantee_expiry_date IS NULL THEN 1
                                       WHEN users_with_role_tour_operator.financial_support_guarantee_expiry_date < CURRENT_DATE THEN 2
                                       ELSE 0
                                   END
                               ELSE 0
                           END ASC,
                           registry.updated_at DESC");
    }
}
