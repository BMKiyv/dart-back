<?php

namespace App\Modules\Authorization\UseCases\Authorization\Handlers;

use App\Modules\Authorization\Models\User;
use App\Modules\Authorization\Models\UserAuthorizationByECP;
use App\Modules\Authorization\UseCases\STD\GenerateQRCode;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\UseCases\Trembita\Nais\Edr\Objects\SubjectObject;
use App\Modules\Hotel\Models\Hotel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SignUpHotelUsingEdr implements CaseHandler
{
    protected string $theUniqueCode;

    protected SubjectObject $subjectObject;

    public function __construct(string $theUniqueCode, SubjectObject $subjectObject)
    {
        $this->theUniqueCode = $theUniqueCode;
        $this->subjectObject = $subjectObject;
    }

    public function handle(): UserAuthorizationByECP
    {
        return DB::transaction(function () {
            $hotel = Hotel::create([
                "title" => $this->subjectObject->getName(),
                "head_full_name" => $this->subjectObject->getHeadName(),
                "address" => $this->subjectObject->getAddress(),
                "name_of_legal_entity" => $this->subjectObject->getLegalName(),
                "code_main" => $this->subjectObject->isIndividualEntrepreneur() ? null : $this->theUniqueCode,
                "code_rnokpp" => $this->subjectObject->isIndividualEntrepreneur() ? $this->theUniqueCode : null,
                "house_type" => $this->subjectObject->address['parts']['house_type'],
                "house_number" => $this->subjectObject->address['parts']['house'],
                "building_type" => $this->subjectObject->address['parts']['house_type'],
                "building_number" => $this->subjectObject->address['parts']['house'],
                "street" => $this->subjectObject->address['parts']['street'],
                "state_id" => $this->subjectObject->getStateId(),
                "district_id" => $this->subjectObject->getDistrictId(),
                "settlement_id" => $this->subjectObject->getSettlementId(),
                "activity_kinds" => $this->subjectObject->getActivityKindsAsString(),
                "record_number" => $this->subjectObject->registration['record_number'],
                "registration" => $this->subjectObject->registration['date'],
                "subject_status" => $this->subjectObject->state,
                "date_of_state_registration" => $this->subjectObject->registration['date'],
                "subject_status_description" => $this->subjectObject->state_text,
                "mail_address" => $this->subjectObject->getAddress(),
                "is_registered" => true,
            ]);

            (new GenerateQRCode($hotel))->handle();

            $user = User::create([
                'role_uuid' => $hotel->uuid,
                'role' => User::ROLE_THE_HOTEL,
                'name' => $this->subjectObject->getHeadName(),
                'email' => $this->subjectObject->getEmail(),
                'password' => bcrypt(Str::random()),
                'is_has_ecp' => true,
                'is_activate_authorization_by_ecp' => true,
                'is_active' => true,
            ]);

            return UserAuthorizationByECP::create([
                'user_uuid' => $user->role_uuid,
                'key' => $this->theUniqueCode,
            ]);
        });
    }
}