<?php

namespace App\Modules\AccessAdministrator\Http\Requests\ContentAdministrator;

use App\Modules\Core\Http\Requests\FormRequest;

final class CreateContentAdministratorRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:6'],
            'full_name' => ['required', 'min:3'],
            'department' => ['required', 'min:2'],
            'position' => ['required', 'min:2'],
            'working_email' => ['required', 'email'],
            'working_phone_number' => ['required', 'min:6'],
        ];
    }
}
