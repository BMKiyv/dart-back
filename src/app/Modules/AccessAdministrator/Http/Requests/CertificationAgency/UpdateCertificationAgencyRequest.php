<?php

namespace App\Modules\AccessAdministrator\Http\Requests\CertificationAgency;

use App\Modules\Core\Http\Requests\FormRequest;

final class UpdateCertificationAgencyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'uuid' => ['required', 'uuid', 'exists:users_with_role_the_certification_agency'],
            'full_name' => ['min:3'],
            'edrpou' => ['min:2'],
            'working_email' => ['email'],
            'phone' => ['min:6'],
            'is_active' => ['bool'],
        ];
    }
}
