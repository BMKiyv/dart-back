<?php

namespace App\Modules\AccessAdministrator\UseCases\PresidingCommissioner\TableOfPresidingCommissioners;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\AccessAdministrator\UseCases\PresidingCommissioner\TableOfPresidingCommissioners\Handlers\BuildTable;

final class TableOfPresidingCommissionersService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
