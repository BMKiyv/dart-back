<?php

namespace App\Modules\ContentAdministrator\Http\Requests\News;

use App\Modules\Core\Http\Requests\FormRequest;

final class DeleteNewsRequest extends FormRequest
{
    /**
     * @return string[][]
     */
    public function rules(): array
    {
        return [
            'uuid' => ['required', 'uuid', 'exists:news'],
        ];
    }
}
