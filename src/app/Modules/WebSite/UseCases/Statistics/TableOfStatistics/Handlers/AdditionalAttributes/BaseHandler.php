<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\AdditionalAttributes;

use App\Modules\WebSite\DTO\RequestForStatisticsDTO;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Builder;

abstract class BaseHandler implements CaseHandler
{
    protected Builder $builder;
    protected RequestForStatisticsDTO $requestForStatisticsDTO;

    public function __construct(Builder $builder, RequestForStatisticsDTO $requestForStatisticsDTO)
    {
        $this->builder = $builder;
        $this->requestForStatisticsDTO = $requestForStatisticsDTO;
    }
}
