<?php

namespace App\Modules\ContentAdministrator\Http\Requests\Presentation;

use App\Modules\Core\Http\Requests\FormRequest;

final class GetPresentationRequest extends FormRequest
{
    /**
     * @return string[][]
     */
    public function rules(): array
    {
        return [
            'uuid' => ['required', 'uuid', 'exists:presentations'],
        ];
    }
}
