<?php

namespace App\Modules\WebSite\Presenters\Registry\STD;

use Yaro\Presenter\AbstractPresenter;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\Hotel\Models\HotelCertificate;

final class STDTheHotelPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'title',
        'name_of_legal_entity',
        'certificate_history',
        'code_main',
        'code_rnokpp',
        'address',
        'street',
        'building_number',
        "state",
        "district",
        "settlement",
        'number_of_single_rooms',
        'number_of_double_rooms',
        'number_of_triple_rooms',
        'number_of_quadruple_rooms',
        'number_of_more_rooms',
        'total_beds_quantity',
        'conference_halls',
        'total_capacity',
        'star_category',
    ];

    public function getCertificateHistoryPresent(): ?HotelCertificate
    {
        return $this->model->hasOne(HotelCertificate::class, 'hotel_uuid', 'uuid')->latest()->first();
    }

    public function getConferenceHallsPresent(): Collection
    {
        return $this->model->conferenceHalls;
    }
}
