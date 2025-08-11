<?php

namespace App\Modules\AccessAdministrator\UseCases\AccessAdministrator\TableOfAccessAdministrators;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\AccessAdministrator\UseCases\AccessAdministrator\TableOfAccessAdministrators\Handlers\BuildTable;

final class TableOfAccessAdministratorsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
