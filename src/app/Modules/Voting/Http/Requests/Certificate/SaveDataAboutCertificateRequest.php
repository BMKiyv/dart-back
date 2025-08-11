<?php

namespace App\Modules\Voting\Http\Requests\Certificate;

use Illuminate\Validation\Rule;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class SaveDataAboutCertificateRequest extends BaseRequest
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
                    ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_SUBMITTED)
            ],
            'service_type' => ['required', 'string'],
            'registered_number' => ['required', 'string'],
            'certificate_term_start' => ['required', 'date'],
            'certificate_term_end' => ['required', 'date'],
            'certificate_validity' => ['required', 'string'],
            'grounds_for_granting' => ['required', 'string'],
            'attachment' => ['file', 'max:5000'],
        ];
    }}
