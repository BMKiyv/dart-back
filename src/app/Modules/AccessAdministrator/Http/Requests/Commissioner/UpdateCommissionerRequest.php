<?php

namespace App\Modules\AccessAdministrator\Http\Requests\Commissioner;

use App\Modules\Core\Http\Requests\FormRequest;

final class UpdateCommissionerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'uuid' => ['uuid', 'exists:users_with_role_commissioner'],
            'full_name' => ['min:3'],
            'identification_number' => ['min:3'],
            'date_of_birth' => ['date'],
            'term_of_office_start' => ['date'],
            'term_of_office_end' => ['date'],
            'work_place' => ['string'],
            'department' => ['min:2'],
            'position' => ['min:2'],
            'working_email' => ['email'],
            'working_phone_number' => ['min:6'],
            'is_active' => ['bool'],
        ];
    }
}
