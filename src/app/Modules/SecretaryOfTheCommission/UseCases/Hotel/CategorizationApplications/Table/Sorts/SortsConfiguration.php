<?php

namespace App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Table\Sorts;

use App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Table\Sorts\ComplexSorting\NameOfLegalEntitySorting;
use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;
use Spatie\QueryBuilder\AllowedSort;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            "categorization_name",
            "number",
            "submitted_at",
            "voting_at",
            "filing_status",
            "review_status",
            AllowedSort::custom('name_of_legal_entity', new NameOfLegalEntitySorting),
        ];
    }
}
