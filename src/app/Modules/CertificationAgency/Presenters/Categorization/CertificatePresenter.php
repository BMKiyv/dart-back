<?php

namespace App\Modules\CertificationAgency\Presenters;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Hotel\Models\HotelCertificate;

final class CertificatePresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "title",
        "certificate_series",
        "certificate_number",
        "certificate_validity",
        "certificate_term_start",
        "certificate_term_end",
        "notes",
        "service_type",
        "grounds_for_granting",
        "registered_number",
        "attachment",
    ];

    public function getAttachmentPresent()
    {
        return $this->model->getFirstMedia(HotelCertificate::$nameOfMediaCollectionForCertificate);
    }
}
