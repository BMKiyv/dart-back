<?php

namespace App\Modules\TourOperator\Jobs\EDR;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\Core\UseCases\Trembita\Nais\Edr\EDRService;
use App\Modules\Core\UseCases\Trembita\Nais\Edr\Objects\SubjectObject;
use App\Modules\TourOperator\Models\TourOperator;
use Illuminate\Support\Facades\Log;

class UpdateEDRTourOperatorDataJob extends BaseJob
{
    private TourOperator $tourOperator;

    public function __construct(TourOperator $tourOperator)
    {
        $this->tourOperator = $tourOperator;
    }

    public function handle(): void
    {
        $theUniqueCode = $this->tourOperator->code_main ?? $this->tourOperator->code_rnokpp;
        if (empty($theUniqueCode)) {
            Log::channel('edr')->error('UpdateEDRTourOperatorDataJob failed for ' . $this->tourOperator->uuid . ' and reason: empty code');

            return;
        }

        try {
            $subject = (new EDRService())->getSubject($theUniqueCode);

            $this->tourOperator->fill($this->getUpdateData($subject));
            $this->tourOperator->update();

            Log::channel('edr')->info('UpdateEDRTourOperatorDataJob success for ' . $this->tourOperator->uuid);

        } catch (\Exception $e) {
            Log::channel('edr')->error('UpdateEDRTourOperatorDataJob failed for ' . $this->tourOperator->uuid . ' and reason: ' . $e->getMessage());
        }
    }

    protected function getUpdateData(SubjectObject $subjectObject): array
    {
        return [
            "head_full_name" => $subjectObject->getHeadName(),
            "location_of_the_activity" => $subjectObject->getAddress(),
            "name_of_legal_entity" => $subjectObject->getLegalName(),
            "house_type" => $subjectObject->address['parts']['house_type'],
            "house_number" => $subjectObject->address['parts']['house'],
            "building_type" => $subjectObject->address['parts']['house_type'],
            "building_number" => $subjectObject->address['parts']['house'],
            "street" => $subjectObject->address['parts']['street'],
            "state_id" => $subjectObject->getStateId(),
            "district_id" => $subjectObject->getDistrictId(),
            "settlement_id" => $subjectObject->getSettlementId(),
            "activity_kinds" => $subjectObject->getActivityKindsAsString(),
            "record_number" => $subjectObject->registration['record_number'],
            "registration" => $subjectObject->registration['date'],
            "subject_status" => $subjectObject->state,
            "date_of_state_registration" => $subjectObject->registration['date'],
            "subject_status_description" => $subjectObject->state_text,
            "mail_address" => $subjectObject->getAddress(),
        ];
    }
}