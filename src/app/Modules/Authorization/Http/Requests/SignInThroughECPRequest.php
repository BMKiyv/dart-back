<?php

namespace App\Modules\Authorization\Http\Requests;

use App\Modules\Core\Http\Requests\FormRequest;

final class SignInThroughECPRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'raw_sign' => ['required', 'string'],
            'redirect' => ['string'],
        ];
    }
}
