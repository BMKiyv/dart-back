<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\AdditionalAttributes;

use Illuminate\Database\Eloquent\Builder;
use App\Modules\Core\Models\GEO\Continent;

final class PrepareNumberOfTouristsOnTheContinents extends BaseHandler
{
    public function handle(): array
    {
        $continents = Continent::query()
            ->when($this->requestForStatisticsDTO->continents, function (Builder $builder) {
                $builder->whereIn('id', $this->requestForStatisticsDTO->continents);
            })
            ->when($this->requestForStatisticsDTO->countries, function (Builder $builder) {
                $builder->whereHas('countries', function ($builder) {
                    $builder->whereIn('id', $this->requestForStatisticsDTO->countries);
                });
            })
            ->get();

        $results = [];
        foreach ($continents as $continent) {
            $results[] = [
                'name' => $continent['name'],
                'number_of_tourists' => (int) $this->builder->clone()->whereHas('country.continent', function ($builder) use ($continent) {
                    $builder->where('id', $continent['id']);
                })->sum('number_of_tourists'),
            ];
        }

        return $results;
    }
}
