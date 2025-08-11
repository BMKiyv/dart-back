<?php

namespace App\Modules\Commissioner\UseCases\Hotel\Voting\Table;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\Commissioner\UseCases\Hotel\Voting\Table\Handlers\BuildTable;

final class TableOfVotingService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
