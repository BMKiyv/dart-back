<?php

namespace App\Modules\ContentAdministrator\Http\Requests\News;

use App\Modules\Core\Http\Requests\FormRequest;

final class UpdateNewsRequest extends FormRequest
{
    /**
     * @return string[][]
     */
    public function rules(): array
    {
        return [
            'uuid' => ['required', 'uuid', 'exists:news'],
            'name' => ['string'],
            'image' => ['file', 'mimes:jpeg,png,jpg,gif', 'max:5000'],
            'text' => ['string'],
            'tags' => ['array', 'nullable'],
            'tags.' => ['string'],
            'main' => ['bool'],
        ];
    }
}
