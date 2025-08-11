<?php

namespace App\Modules\Core\UseCases\GEO\Handlers;

use App\Modules\Core\Models\GEO\Continent;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;

final class GetContinents implements CaseHandler
{
    public function handle(): Collection
    {
        return Continent::query()
            ->orderBy('name')
            ->get();
    }
}
