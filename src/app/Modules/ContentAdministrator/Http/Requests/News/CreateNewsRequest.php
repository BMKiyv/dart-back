<?php

namespace App\Modules\ContentAdministrator\Http\Requests\News;

use App\Modules\Core\Http\Requests\FormRequest;

final class CreateNewsRequest extends FormRequest
{
    /**
     * @return string[][]
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'image' => ['required', 'file', 'mimes:jpeg,png,jpg,gif', 'max:5000'],
            'text' => ['required', 'string'],
            'tags' => ['array'],
            'tags.' => ['string'],
            'main' => ['required', 'bool'],
        ];
    }
}
