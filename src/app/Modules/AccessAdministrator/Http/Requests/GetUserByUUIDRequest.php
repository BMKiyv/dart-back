<?php

namespace App\Modules\AccessAdministrator\Http\Requests;

use App\Modules\Core\Http\Requests\FormRequest;

final class GetUserByUUIDRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'user_uuid' => ['required', 'exists:users,role_uuid'],
        ];
    }
}
