<?php

namespace App\Modules\SecretaryOfTheCommission\UseCases\Hotel\HistoryVoting\Table;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\SecretaryOfTheCommission\UseCases\Hotel\HistoryVoting\Table\Handlers\BuildTable;

final class TableOfHistoryVotingService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
