<?php

namespace App\Modules\Hotel\UseCases\CategorizationRequest\Table\Sorts;

use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            "categorization_name",
            "number",
            "submitted_at",
            "filing_status",
            "review_status",
        ];
    }
}
