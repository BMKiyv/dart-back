<?php

namespace App\Modules\ContentAdministrator\UseCases\News\Table;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\ContentAdministrator\UseCases\News\Table\Handlers\BuildTable;

final class TableOfNewsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
