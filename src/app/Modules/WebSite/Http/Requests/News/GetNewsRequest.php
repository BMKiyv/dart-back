<?php

namespace App\Modules\WebSite\Http\Requests\News;

use App\Modules\Core\Http\Requests\FormRequest;

final class GetNewsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'tag' => ['string'],
        ];
    }
}
