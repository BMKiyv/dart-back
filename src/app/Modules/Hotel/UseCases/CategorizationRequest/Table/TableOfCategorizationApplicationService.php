<?php

namespace App\Modules\Hotel\UseCases\CategorizationRequest\Table;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\Hotel\UseCases\CategorizationRequest\Table\Handlers\BuildTable;
use App\Modules\Hotel\UseCases\CategorizationRequest\Table\Handlers\GetFlagIndicatingWhetherTheUserHasADraft;
use App\Modules\Hotel\UseCases\CategorizationRequest\Table\Handlers\GetFlagIndicatingWhetherTheUserCreatedAnApplicationInTheCurrentPeriod;

final class TableOfCategorizationApplicationService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }

    public function getFlagIndicatingWhetherTheUserHasADraft(): bool
    {
        return (new GetFlagIndicatingWhetherTheUserHasADraft)->handle();
    }

    public function getFlagIndicatingWhetherTheUserCreatedAnApplicationInTheCurrentPeriod(): bool
    {
        return (new GetFlagIndicatingWhetherTheUserCreatedAnApplicationInTheCurrentPeriod)->handle();
    }
}
