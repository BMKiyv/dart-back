<?php

namespace App\Modules\CertificationAgency\Http\Requests\CategorizationRequest;

use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

final class AddCategorizationRequestInDraftRequest extends FormRequest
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

    public function checkIfCreationIsAllowed(): void
    {
        $notAllowedCreation = CategorizationApplication::query()
            ->where('certification_agency_uuid', Auth::id())
            ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_DRAFT)
            ->exists();

        if($notAllowedCreation) {
            $this->throwValidationException([
                'application' => 'You already have a draft!'
            ]);
        }
    }

    public function messages(): array
    {
        return [
            'hotel_uuid.unique' => __('validation.unique_certification_agency_hotel_uuid'),
        ];
    }
}
