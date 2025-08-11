<?php

namespace App\Modules\CertificationAgency\Presenters\Categorization\StructureForRenderingForm;

use App\Modules\Core\Presenter\BasePresenter;
use App\Modules\Hotel\Models\HotelCertificate;
use App\Modules\Hotel\Models\Hotel;
use App\Modules\Core\Presenter\EloquentPresenter;
use App\Modules\CertificationAgency\Presenters\CertificatePresenter;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CriterionValue;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class CategorizationApplicationPresenter extends BasePresenter
{
    protected $arrayable = [
        "uuid",
        "filing_status",
        "review_status",
        "is_signed",
        "is_viewed",
        "applied_at",
        "voting_at",
        "criteria",
        "schedule_attachment",
        "archive",
        "hotel",
        "certificate",
        "created_at",
    ];

    protected function prepareChildPresenters(): void
    {
        EloquentPresenter::setPresenter(HotelCertificate::class, CertificatePresenter::class);
        EloquentPresenter::setPresenter(CriterionValue::class, CriterionValuePresenter::class);
    }

    public function getCriteriasPresent()
    {
        return $this->model->getRelationValue('criterias');
    }

    public function getScheduleAttachmentPresent()
    {
        return $this->model->getMedia(CategorizationApplication::$nameOfMediaCollectionForScheduleAttachment)->toArray();
    }

    public function getArchivePresent()
    {
        return $this->model->getFirstMedia(CategorizationApplication::$nameOfMediaCollectionForArchive);
    }

    public function getCertificatePresent()
    {
        return $this->model->getRelationValue('certificate');
    }

    public function getHotelPresent()
    {
        return Hotel::where(['uuid' => $this->model->user_uuid])->first();
    }
}
