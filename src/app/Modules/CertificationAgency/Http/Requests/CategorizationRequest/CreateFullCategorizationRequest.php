<?php

namespace App\Modules\CertificationAgency\Http\Requests\CategorizationRequest;

use App\Modules\Core\Http\Requests\FormRequest;
use Illuminate\Validation\Rule;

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
            'hotel_uuid' => ['required',
                Rule::unique('hotel_categorization_applications', 'user_uuid'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'hotel_uuid.unique' => __('validation.unique_certification_agency_hotel_uuid'),
        ];
    }
}
