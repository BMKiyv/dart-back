<?php

namespace App\Modules\AccessAdministrator\Http\Requests\CertificationAgency;

use App\Modules\Core\Http\Requests\FormRequest;

final class CreateCertificationAgencyRequest extends FormRequest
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
            'edrpou' => ['required', 'min:2'],
            'phone' => ['required', 'min:6'],
            'working_email' => ['required', 'email'],
        ];
    }
}
