<?php

namespace App\Modules\Hotel\Presenters;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Hotel\Models\HotelCertificate;
use App\Modules\Core\Presenter\EloquentPresenter;

final class HotelPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "head_full_name",
        "star_category",
        "address",
        "title",
        "name_of_legal_entity",
        "notes",
        "code_main",
        "code_main_department",
        "certificate_history",
        "conference_halls",
        "code_rnokpp",
        "house_type",
        "house_number",
        "building_type",
        "building_number",
        "street",
        "state",
        "district",
        "settlement",
        "population_item",
        "activity_kinds",
        "total_number_of_service_personnel",
        "record_number",
        "registration",
        "subject_status",
        "date_of_state_registration",
        "subject_status_description",
        "total_beds_quantity",
        "total_sum_number_rooms",
        "mail_address",
        "qr_code",
        "is_registered",
        "created_at",
        "updated_at",
    ];

    protected function prepareChildPresenters(): void
    {
        EloquentPresenter::setPresenter(HotelCertificate::class, CertificatePresenter::class);
    }

    public function getCertificateHistoryPresent()
    {
        return $this->model->certificateHistory()->latest()->first();
    }
}
