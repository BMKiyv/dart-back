<?php

namespace App\Modules\AccessAdministrator\UseCases\Hotel\TableOfHotels;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\AccessAdministrator\UseCases\Hotel\TableOfHotels\Handlers\BuildTable;

final class TableOfHotelsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
