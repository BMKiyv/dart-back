<?php

namespace App\Modules\CertificationAgency\Http\Requests\CategorizationRequest;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class DeleteCategorizationApplicationRequest extends FormRequest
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
                    ->where('certification_agency_uuid', Auth::id())
                    ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_DRAFT)
                    ->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_SUBMISSION),
            ],
        ];
    }
}
