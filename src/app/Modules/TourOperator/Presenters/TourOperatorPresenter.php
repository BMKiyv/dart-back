<?php

namespace App\Modules\TourOperator\Presenters;

use Carbon\Carbon;
use Yaro\Presenter\AbstractPresenter;

final class TourOperatorPresenter extends AbstractPresenter
{
    protected $arrayable = [
        "uuid",
        "head_full_name",
        "license_number",
        "license_file_number",
        "decision_number",
        "date_of_decision",
        "inn_of_licensee",
        "licensee",
        "location_of_the_activity",
        "availability_information",
        "type_of_activity",
        "financial_support_of_the_tour_operator",
        "financial_support_guarantee_amount",
        "financial_support_guarantee_expiry_date",
        "financial_support_guarantee_expired",
        "experience_of_the_supervisor",
        "qualification_of_the_supervisor",
        "diploma_series",
        "diploma_number",
        "name_of_insurance",
        "name_of_legal_entity",
        "code_main",
        "code_rnokpp",
        "total_average_employees",
        "house_type",
        "house_number",
        "building_type",
        "building_number",
        "street",
        "population_item",
        "state",
        "district",
        "settlement",
        "settlement",
        "zip",
        "katottg",
        "activity_kinds",
        "record_number",
        "registration",
        "subject_status",
        "date_of_state_registration",
        "subject_status_description",
        "mail_address",
        "qr_code",
        "created_at",
        "updated_at",
    ];

    public function getFinancialSupportGuaranteeExpiredPresent(): bool
    {
        return $this->model->financial_support_guarantee_expiry_date && Carbon::parse($this->model->financial_support_guarantee_expiry_date)->isPast();
    }
}
