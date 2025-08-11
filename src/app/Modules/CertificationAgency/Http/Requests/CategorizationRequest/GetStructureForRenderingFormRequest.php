<?php

namespace App\Modules\CertificationAgency\Http\Requests\CategorizationRequest;

use Illuminate\Validation\Rule;
use App\Modules\Core\Http\Requests\FormRequest;

final class GetStructureForRenderingFormRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'categorization_application_uuid' => [
                'uuid',
                Rule::exists('hotel_categorization_applications', 'uuid')
            ],
        ];
    }
}
