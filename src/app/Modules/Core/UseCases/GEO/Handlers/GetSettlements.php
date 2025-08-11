<?php

namespace App\Modules\Core\UseCases\GEO\Handlers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\Models\GEO\Settlement;
use Illuminate\Database\Eloquent\Collection;

final class GetSettlements implements CaseHandler
{
    private ?int $districtID;

    public function __construct(?int $districtID)
    {
        $this->districtID = $districtID;
    }

    public function handle(): Collection
    {
        return Cache::remember("geo_settlements_district_id:_{$this->districtID}", 10, function () {
            return Settlement::query()
                ->when($this->districtID, function (Builder $builder) {
                    $builder->where('district_id', $this->districtID);
                })
                ->orderBy('id')
                ->get();
        });
    }
}
