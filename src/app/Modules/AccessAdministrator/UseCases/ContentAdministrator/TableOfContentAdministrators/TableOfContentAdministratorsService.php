<?php

namespace App\Modules\AccessAdministrator\UseCases\ContentAdministrator\TableOfContentAdministrators;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\AccessAdministrator\UseCases\ContentAdministrator\TableOfContentAdministrators\Handlers\BuildTable;

final class TableOfContentAdministratorsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
