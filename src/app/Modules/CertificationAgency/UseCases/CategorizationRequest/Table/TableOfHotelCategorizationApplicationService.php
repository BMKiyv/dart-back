<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table\Handlers\BuildTable;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table\Handlers\GetFlagIndicatingWhetherTheUserHasADraft;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table\Handlers\GetFlagIndicatingWhetherTheUserCreatedAnApplicationInTheCurrentPeriod;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Table\Handlers\SearchHotels;

final class TableOfHotelCategorizationApplicationService implements TableService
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

    public function searchHotels(string $q)
    {
        return (new SearchHotels($q))->handle();
    }
}
