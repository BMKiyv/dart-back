<?php

namespace App\Modules\Core\UseCases\GEO;

use Illuminate\Database\Eloquent\Collection;
use App\Modules\Core\UseCases\GEO\Handlers\GetStates;
use App\Modules\Core\UseCases\GEO\Handlers\GetDistricts;
use App\Modules\Core\UseCases\GEO\Handlers\GetCountries;
use App\Modules\Core\UseCases\GEO\Handlers\GetContinents;
use App\Modules\Core\UseCases\GEO\Handlers\GetSettlements;

final class GEOService
{
    public function getContinents(): Collection
    {
        return (new GetContinents)->handle();
    }

    public function getCountries(array $continents = []): Collection
    {
        return (new GetCountries($continents))->handle();
    }

    public function getStates(): Collection
    {
        return (new GetStates)->handle();
    }

    public function getDistricts(?int $stateID): Collection
    {
        return (new GetDistricts($stateID))->handle();
    }

    public function getSettlements(?int $districtsID): Collection
    {
        return (new GetSettlements($districtsID))->handle();
    }
}
