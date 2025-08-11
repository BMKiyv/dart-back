<?php

namespace App\Modules\AccessAdministrator\Http\Requests\DeputyPresidingCommissioner;

use App\Modules\Core\Http\Requests\FormRequest;

final class UpdateDeputyPresidingCommissionerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'uuid' => ['required', 'uuid', 'exists:users_with_role_the_deputy_presiding_commissioner'],
            'full_name' => ['min:3'],
            'department' => ['min:2'],
            'position' => ['min:2'],
            'working_email' => ['email'],
            'working_phone_number' => ['min:6'],
            'is_active' => ['bool'],
        ];
    }
}
