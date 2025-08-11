<?php

namespace App\Modules\Core\UseCases\GEO\Handlers;

use Illuminate\Support\Facades\Cache;
use App\Modules\Core\Models\GEO\Country;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

final class GetCountries implements CaseHandler
{
    private array $continents;

    public function __construct(array $continents)
    {
        $this->continents = $continents;
    }

    public function handle(): Collection
    {
        return Cache::remember("geo_countries_continent:" . implode(',', $this->continents), 10, function () {
            return Country::query()
                ->when($this->continents, function (Builder $builder) {
                    $builder->whereIn('continent_id', $this->continents);
                })
                ->orderBy('id')
                ->get();
        });
    }
}
