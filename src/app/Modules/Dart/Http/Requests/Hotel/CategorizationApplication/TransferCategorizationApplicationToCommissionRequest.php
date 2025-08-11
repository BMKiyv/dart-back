<?php

namespace App\Modules\Dart\Http\Requests\Hotel\CategorizationApplication;

use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Core\Http\Requests\FormRequest;
use Illuminate\Validation\Rule;

final class TransferCategorizationApplicationToCommissionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'uuid' => [
                'required',
                'uuid',
                Rule::exists('hotel_categorization_applications', 'uuid')
                    ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_SUBMITTED)
                    ->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_PENDING_REVIEW),
            ],
        ];
    }
}
