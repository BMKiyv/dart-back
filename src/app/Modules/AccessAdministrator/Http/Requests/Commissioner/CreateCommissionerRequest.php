<?php

namespace App\Modules\AccessAdministrator\Http\Requests\Commissioner;

use App\Modules\Core\Http\Requests\FormRequest;

final class CreateCommissionerRequest extends FormRequest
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
            'identification_number' => ['required', 'min:3'],
            'date_of_birth' => ['required', 'date'],
            'term_of_office_start' => ['required', 'date'],
            'term_of_office_end' => ['required', 'date'],
            'work_place' => ['required', 'string'],
            'department' => ['required', 'min:2'],
            'position' => ['required', 'min:2'],
            'working_email' => ['required', 'email'],
            'working_phone_number' => ['required', 'min:6'],
        ];
    }
}
