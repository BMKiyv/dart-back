<?php

namespace App\Modules\WebSite\UseCases\Registry\Additional\Handlers\STD;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\TourOperator;
use App\Modules\WebSite\Presenters\Registry\STD\STDTheTourOperatorPresenter;

final class GetTourOperator implements CaseHandler
{
    private string $tour_operator_uuid;

    public function __construct(string $tour_operator_uuid)
    {
        $this->tour_operator_uuid = $tour_operator_uuid;
    }

    public function handle(): TourOperator
    {
        return (new TourOperator)
            ->setPresenterClass(STDTheTourOperatorPresenter::class)
            ->where('uuid', $this->tour_operator_uuid)
            ->first();
    }
}
