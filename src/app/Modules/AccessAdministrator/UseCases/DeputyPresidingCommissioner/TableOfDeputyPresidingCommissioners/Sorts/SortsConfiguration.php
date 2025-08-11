<?php

namespace App\Modules\AccessAdministrator\UseCases\DeputyPresidingCommissioner\TableOfDeputyPresidingCommissioners\Sorts;

use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            "full_name",
            "position",
            "working_phone_number",
            "created_at",
        ];
    }
}
