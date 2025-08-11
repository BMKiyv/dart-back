<?php

namespace App\Modules\WebSite\Presenters\Registry\STD;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Yaro\Presenter\AbstractPresenter;

final class STDTheTourOperatorPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'license_number',
        'decision_number',
        'date_of_decision',
        'type_of_activity',
        'inn_of_licensee',
        'location_of_the_activity',
        'financial_support_of_the_tour_operator',
        'financial_support_guarantee_amount',
        'financial_support_guarantee_expiry_date',
        'financial_support_guarantee_expired',
        'name_of_insurance',
        'name',
        'code_main',
        'code_rnokpp',
        'head_full_name',
        'subject_status',
        'availability_information',
        'address',
    ];

    public function getAddressPresent(): ?string
    {
        return $this->model->street;
    }

    public function getNamePresent(): ?string
    {
        return $this->model->registry->name ?? null;
    }

    public function getTypeOfActivityPresent(): Collection
    {
        return $this->model->typeOfActivity;
    }

    public function getAvailabilityInformationPresent(): Collection
    {
        return $this->model->availabilityInformation;
    }

    public function getFinancialSupportGuaranteeExpiredPresent(): bool
    {
        return $this->model->financial_support_guarantee_expiry_date && Carbon::parse($this->model->financial_support_guarantee_expiry_date)->isPast();
    }
}
