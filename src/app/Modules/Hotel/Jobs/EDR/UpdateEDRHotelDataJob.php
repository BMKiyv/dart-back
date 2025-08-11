<?php

namespace App\Modules\Hotel\Jobs\EDR;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\Core\UseCases\Trembita\Nais\Edr\EDRService;
use App\Modules\Core\UseCases\Trembita\Nais\Edr\Objects\SubjectObject;
use App\Modules\Hotel\Models\Hotel;
use Illuminate\Support\Facades\Log;

class UpdateEDRHotelDataJob extends BaseJob
{
    private Hotel $hotel;

    public function __construct(Hotel $hotel)
    {
        $this->hotel = $hotel;
    }

    public function handle(): void
    {
        $theUniqueCode = $this->hotel->code_main ?? $this->hotel->code_rnokpp;
        if (empty($theUniqueCode)) {
            Log::channel('edr')->error('UpdateEDRHotelDataJob failed for ' . $this->hotel->uuid . ' and reason: empty code');

            return;
        }

        try {
            $subject = (new EDRService())->getSubject($theUniqueCode);

            $this->hotel->fill($this->getUpdateData($subject));
            $this->hotel->update();

            Log::channel('edr')->info('UpdateEDRHotelDataJob success for ' . $this->hotel->uuid);

        } catch (\Exception $e) {
            Log::channel('edr')->error('UpdateEDRHotelDataJob failed for ' . $this->hotel->uuid . ' and reason: ' . $e->getMessage());
        }
    }

    protected function getUpdateData(SubjectObject $subjectObject): array
    {
        return [
            "title" => $subjectObject->getName(),
            "head_full_name" => $subjectObject->getHeadName(),
            "address" => $subjectObject->getAddress(),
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
            "is_registered" => true,
        ];
    }
}