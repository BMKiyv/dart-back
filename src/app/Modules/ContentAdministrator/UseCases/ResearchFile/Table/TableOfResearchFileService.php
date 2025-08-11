<?php

namespace App\Modules\ContentAdministrator\UseCases\ResearchFile\Table;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\ContentAdministrator\UseCases\ResearchFile\Table\Handlers\BuildTable;

final class TableOfResearchFileService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
