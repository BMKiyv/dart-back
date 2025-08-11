<?php

namespace App\Modules\Dart\Http\Requests\TourOperator\Report;

use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\Core\Http\Requests\FormRequest;
use Illuminate\Validation\Rule;

final class ApproveReportRequest extends FormRequest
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
                Rule::exists('tour_operator_reports', 'uuid')
                    ->where('filing_status', Report::FILING_STATUS_THE_SUBMITTED)
                    ->where('review_status', Report::REVIEW_STATUS_THE_PENDING_REVIEW),
            ],
        ];
    }
}
