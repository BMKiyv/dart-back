<?php

namespace App\Modules\AccessAdministrator\UseCases\EventLog\TableOfEventLog\Sorts;

use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            "uuid",
            'username',
            'action',
            'ip',
            'date_time',
        ];
    }
}
