<?php

namespace App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Sorts;

use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Sorts\ComplexSorting\FinancialSupportGuaranteeExpired;
use Spatie\QueryBuilder\AllowedSort;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            'type',
            'name',
            'state',
            'settlement',
            'code_edrpou',
            AllowedSort::custom('financial_support_guarantee_expired', new FinancialSupportGuaranteeExpired),
        ];
    }
}
