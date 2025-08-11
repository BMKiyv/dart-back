<?php

namespace App\Modules\Core\UseCases\GEO\Handlers;

use App\Modules\Core\Models\GEO\State;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;

final class GetStates implements CaseHandler
{
    public function handle(): Collection
    {
        return State::query()->orderBy('id')->get();
    }
}
