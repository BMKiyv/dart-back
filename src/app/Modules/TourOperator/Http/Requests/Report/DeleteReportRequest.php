<?php

namespace App\Modules\TourOperator\Http\Requests\Report;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class DeleteReportRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'report_uuid' => [
                'required',
                'uuid',
                Rule::exists('tour_operator_reports', 'uuid')
                    ->where('user_uuid', Auth::id())
                    ->where('filing_status', Report::FILING_STATUS_THE_DRAFT)
                    ->where('review_status', Report::REVIEW_STATUS_THE_WAITING_FOR_SUBMISSION),
            ],
        ];
    }
}
