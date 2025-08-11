<?php

namespace App\Modules\ContentAdministrator\UseCases\Statistics\TourismReport\Handlers\Internal;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\ContentAdministrator\Models\TourismReportData;

final class CalculateGrowthPercentage implements CaseHandler
{
    private array $countries = [];
    private array $continents = [];

    private string $typeOfTourism;
    private Carbon $startOfQuarter;
    private int $currentNumberOfTourists;

    public function __construct(
        string $typeOfTourism,
        Carbon $startOfQuarter,
        int $currentNumberOfTourists
    )
    {
        $this->typeOfTourism = $typeOfTourism;
        $this->startOfQuarter = $startOfQuarter;
        $this->currentNumberOfTourists = $currentNumberOfTourists;
    }

    public function handle(): ?string
    {
        $builder = TourismReportData::query()
            ->where('type', $this->typeOfTourism)
            ->when($this->countries, function (Builder $builder) {
                $builder->whereIn('country_id', $this->countries);
            })
            ->when($this->continents, function (Builder $builder) {
                $builder->whereHas('country.continent', function ($builder) {
                    $builder->whereIn('id', $this->continents);
                });
            })
            ->where('from_date', $this->startOfQuarter->subQuarter());

        $notExistsPreviousReport = !(clone $builder)->exists();

        if($notExistsPreviousReport) {
            return null;
        }

        $previousNumberOfTourists = $builder->sum('number_of_tourists');

        if($previousNumberOfTourists == $this->currentNumberOfTourists) {
            return 0;
        } elseif($previousNumberOfTourists == 0 and $this->currentNumberOfTourists > 0) {
            return 100;
        }

        $result = bcsub($this->currentNumberOfTourists, $previousNumberOfTourists);
        $result = bcmul($result, 100);

        return bcdiv($result, $previousNumberOfTourists);
    }

    public function setCountries($countries): CalculateGrowthPercentage
    {
        $this->countries = $countries;

        return $this;
    }

    public function setContinents($continents): CalculateGrowthPercentage
    {
        $this->continents = $continents;

        return $this;
    }
}
