<?php

namespace App\Modules\CertificationAgency\Http\Requests\CategorizationRequest;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Query\Builder;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class EditCategorizationRequest extends FormRequest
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
                    ->where(function (Builder $builder) {
                        $builder->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_SUBMISSION);
                        $builder->orWhere('review_status', CategorizationApplication::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT);
                    })
            ],

            'criterias' => ['array'],
            'criterias.*.uuid' => ['required', 'uuid', 'exists:hotel_categorization_criterias'],
            'criterias.*.value' => ['nullable'],

            'delete_criterias.*' => ['required', 'uuid', 'exists:hotel_categorization_criterias_values,uuid'],
            'delete_attachments.*' => [
                'required',
                'uuid',
                'exists:media,id',
            ],
            'hotel_uuid' => ['required'],
        ];
    }
}
