<?php

namespace App\Modules\AccessAdministrator\UseCases\CertificationAgency\ActionsWithCertificationAgency\Handlers;

use App\Modules\AccessAdministrator\DTO\Users\CertificationAgency\UpdateCertificationAgencyDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;
use App\Modules\CertificationAgency\Models\CertificationAgency;
use App\Modules\Authorization\Models\User;

final class UpdateCertificationAgency extends BaseCreateUser
{
    private UpdateCertificationAgencyDTO $userDTO;

    public function __construct(UpdateCertificationAgencyDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
        $certificationAgency = CertificationAgency::find($this->userDTO->uuid);
        $certificationAgency->update($this->userDTO->toArray());

        if (isset($this->userDTO->is_active)) {
            $certificationAgency->user->update(['is_active' => $this->userDTO->is_active]);
        }

        $certificationAgency->refresh();

        return $certificationAgency->user;
    }
}
