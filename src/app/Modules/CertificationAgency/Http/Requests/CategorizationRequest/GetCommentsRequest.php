<?php

namespace App\Modules\CertificationAgency\Http\Requests\CategorizationRequest;

use Illuminate\Validation\Rule;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class GetCommentsRequest extends FormRequest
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
                'required',
                'uuid',
                Rule::exists('hotel_categorization_applications', 'uuid')
                    ->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT)
            ],
        ];
    }
}
