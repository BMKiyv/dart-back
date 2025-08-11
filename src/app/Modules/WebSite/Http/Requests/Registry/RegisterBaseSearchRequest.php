<?php

namespace App\Modules\WebSite\Http\Requests\Registry;

use App\Modules\Core\Http\Requests\FormRequest;

final class RegisterBaseSearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'query' => ['required', 'string'],
        ];
    }
}
