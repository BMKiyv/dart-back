<?php

namespace App\Modules\DeputyPresidingCommissioner\Http\Requests\Hotel\CategorizationApplication;

use Illuminate\Validation\Rule;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class GetCategorizationApplicationRequest extends FormRequest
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
                    ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_SUBMITTED),
            ],
        ];
    }
}
