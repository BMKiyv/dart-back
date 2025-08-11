<?php

namespace App\Modules\Authorization\Http\Requests;

use App\Modules\Core\Http\Requests\FormRequest;

final class SignInThroughBasicCredentialsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
            'redirect' => ['string'],
        ];
    }
}
