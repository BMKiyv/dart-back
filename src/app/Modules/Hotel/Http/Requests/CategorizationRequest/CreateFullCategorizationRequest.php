<?php

namespace App\Modules\Hotel\Http\Requests\CategorizationRequest;

use App\Modules\Core\Http\Requests\FormRequest;

final class CreateFullCategorizationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'criterias' => ['array'],
            'criterias.*.uuid' => ['required', 'uuid', 'exists:hotel_categorization_criterias'],
            'criterias.*.value' => ['nullable'],
        ];
    }
}
