<?php

namespace App\Modules\ContentAdministrator\Http\Requests\Presentation;

use App\Modules\Core\Http\Requests\FormRequest;

final class CreatePresentationRequest extends FormRequest
{
    /**
     * @return string[][]
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'attachment' => ['required', 'file', 'max:5000'],
        ];
    }
}
