<?php

namespace App\Modules\WebSite\UseCases\Registry\Additional;

use App\Modules\Hotel\Models\Hotel;
use App\Modules\TourOperator\Models\TourOperator;
use App\Modules\WebSite\UseCases\Registry\Additional\Handlers\BasicSearch;
use App\Modules\WebSite\UseCases\Registry\Additional\Handlers\STD\GetHotel;
use App\Modules\WebSite\UseCases\Registry\Additional\Handlers\STD\GetTourOperator;

final class RegistryService
{
    public function basicSearch(string $query): array
    {
        return (new BasicSearch($query))->handle();
    }

    public function getSTDTheHotel(string $hotel_uuid): Hotel
    {
        return (new GetHotel($hotel_uuid))->handle();
    }

    public function getTourOperator(string $tour_operator_uuid): TourOperator
    {
        return (new GetTourOperator($tour_operator_uuid))->handle();
    }
}
