<?php

namespace App\Modules\Core\UseCases\GEO\Handlers;

use App\Modules\Core\Models\GEO\District;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;

final class GetDistricts implements CaseHandler
{
    private ?int $stateID;

    public function __construct(?int $stateID)
    {
        $this->stateID = $stateID;
    }

    public function handle(): Collection
    {
        return District::query()
            ->when($this->stateID, function (Builder $builder) {
                $builder->where('state_id', $this->stateID);
            })
            ->orderBy('id')
            ->get();
    }
}
