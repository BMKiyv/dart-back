<?php

namespace App\Modules\WebSite\UseCases\Registry\Additional\Handlers\STD;

use App\Modules\Hotel\Models\Hotel;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\WebSite\Presenters\Registry\STD\STDTheHotelPresenter;

final class GetHotel implements CaseHandler
{
    private string $hotel_uuid;

    public function __construct(string $hotel_uuid)
    {
        $this->hotel_uuid = $hotel_uuid;
    }

    public function handle(): Hotel
    {
        return (new Hotel)
            ->setPresenterClass(STDTheHotelPresenter::class)
            ->where('uuid', $this->hotel_uuid)
            ->first();
    }
}
