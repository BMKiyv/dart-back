<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\ReceiveDataOfVoting\TableOfParticipants\Sorts;

use App\Modules\Voting\UseCases\Hotel\Handlers\ReceiveDataOfVoting\TableOfParticipants\Sorts\ComplexSorting\PositionSorting;
use App\Modules\Voting\UseCases\Hotel\Handlers\ReceiveDataOfVoting\TableOfParticipants\Sorts\ComplexSorting\FullNameSorting;
use App\Modules\Core\UseCases\Table\Sorts\SortsConfiguration as Configuration;
use Spatie\QueryBuilder\AllowedSort;

final class SortsConfiguration implements Configuration
{
    public function get(): array
    {
        return [
            "vote",
            "date_of_voting",
            AllowedSort::custom('full_name', new FullNameSorting),
            AllowedSort::custom('position', new PositionSorting),
        ];
    }
}
