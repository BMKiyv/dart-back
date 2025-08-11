<?php

namespace App\Modules\DeputyPresidingCommissioner\UseCases\TourOperator\Report\Table\Sorts;

use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            "name",
            "number",
            "signed_at",
            "filing_status",
            "review_status",
        ];
    }
}
