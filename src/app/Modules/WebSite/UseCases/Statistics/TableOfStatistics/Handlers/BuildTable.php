<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers;

use Illuminate\Database\Eloquent\Builder;
use App\Modules\WebSite\DTO\RequestForStatisticsDTO;
use App\Modules\ContentAdministrator\Models\TourismReportData;
use App\Modules\Core\UseCases\Table\Handlers\BaseBuildingTable;
use App\Modules\WebSite\Presenters\Statistics\TableOfStatisticsPresenter;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Sorts\SortsConfiguration;
use App\Modules\WebSite\UseCases\Registry\TableOfRegistry\Filters\BaseFiltersConfiguration;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\AdditionalAttributes\PrepareTotalGrowthPercentage;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\AdditionalAttributes\PrepareTotalNumberOfTourists;
use App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\AdditionalAttributes\PrepareNumberOfTouristsOnTheContinents;

final class BuildTable extends BaseBuildingTable
{
    private Builder $baseBuilder;

    private int $totalNumberOfTourists;
    private ?string $totalGrowthPercentage;
    private array $numberOfTouristsOnTheContinents;
    private RequestForStatisticsDTO $requestForStatisticsDTO;

    public function __construct(RequestForStatisticsDTO $requestForStatisticsDTO)
    {
        config(['json-api-paginate.max_results' => 300]);

        $this->requestForStatisticsDTO = $requestForStatisticsDTO;
        $this->baseBuilder = (new PrepareBaseSQLBuilder($requestForStatisticsDTO))->handle();
        $this->totalNumberOfTourists = (new PrepareTotalNumberOfTourists($this->getBuilder(), $requestForStatisticsDTO))->handle();
        $this->totalGrowthPercentage = (new PrepareTotalGrowthPercentage($this->getBuilder(), $requestForStatisticsDTO, $this->totalNumberOfTourists))->handle();
        $this->numberOfTouristsOnTheContinents = (new PrepareNumberOfTouristsOnTheContinents($this->getBuilder(), $requestForStatisticsDTO))->handle();

        parent::__construct();
    }

    public function prepareConfiguration(): void
    {
        $this->setConfiguration(
            new TourismReportData,
            new SortsConfiguration,
            new BaseFiltersConfiguration,
        );
    }

    protected function prepareModel(): void
    {
        $this->model->setPresenterClass(TableOfStatisticsPresenter::class);
    }

    protected function prepareBuilder(): void
    {
        $totalNumberOfTouristsInPercent = $this->totalNumberOfTourists == 0 ? 0 : bcdiv(100, $this->totalNumberOfTourists);

        $this->builder->setQuery($this->getBuilder()->getQuery());

        $this->builder->leftJoin('countries', 'tourism_report_data.country_id', '=', 'countries.id');

        $this->builder->select('countries.id', 'countries.continent_id', 'countries.map_id', 'countries.name', 'tourism_report_data.number_of_tourists', 'tourism_report_data.growth_percentage');
        $this->builder->selectRaw("round($totalNumberOfTouristsInPercent * COALESCE(tourism_report_data.number_of_tourists, 0), 4) as number_of_tourists_in_percent");

        $this->builder->defaultSort('countries.id');
    }

    private function getBuilder(): Builder
    {
        return $this->baseBuilder->clone();
    }

    public function handle(): array
    {
        $table = parent::handle()->toArray();

        $additionalData = [
            'type_of_tourism' => $this->requestForStatisticsDTO->typeOfTourism,
            'total_number_of_tourists' => $this->totalNumberOfTourists,
            'total_growth_percentage' => $this->totalGrowthPercentage,
            'total_number_of_tourists_on_continents' => $this->numberOfTouristsOnTheContinents,
        ];

        return $additionalData + $table;
    }
}
