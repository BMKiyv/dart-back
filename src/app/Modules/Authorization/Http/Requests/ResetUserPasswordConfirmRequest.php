<?php

namespace App\Modules\Authorization\Http\Requests;

use App\Modules\Core\Http\Requests\FormRequest;

final class ResetUserPasswordConfirmRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'token' => ['required', 'exists:users_reset_password_token'],
            'password' => ['required', 'min:8', 'confirmed'],
        ];
    }
}
