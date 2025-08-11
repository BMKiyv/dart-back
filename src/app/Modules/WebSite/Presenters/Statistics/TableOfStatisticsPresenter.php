<?php

namespace App\Modules\WebSite\Presenters\Statistics;

use Yaro\Presenter\AbstractPresenter;

final class TableOfStatisticsPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'name',
        'map_id',
        'continent_id',
        'number_of_tourists',
        'growth_percentage',
        'number_of_tourists_in_percent',
    ];

    public function getContinentPresent(): string
    {
        return $this->model->continent->name;
    }

    public function getGrowthPercentagePresent(): ?string
    {
        return $this->model->growth_percentage;
    }

    public function getNumberOfTouristsPresent(): int
    {
        return $this->model->number_of_tourists ?? 0;
    }
}
