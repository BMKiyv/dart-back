<?php

namespace App\Modules\Voting\Http\Requests\Certificate;

use Illuminate\Validation\Rule;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class GetInitialDataAboutCertificateRequest extends BaseRequest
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
        ];
    }
}
