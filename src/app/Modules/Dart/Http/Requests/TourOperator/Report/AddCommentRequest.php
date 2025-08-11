<?php

namespace App\Modules\Dart\Http\Requests\TourOperator\Report;

use Illuminate\Validation\Rule;
use App\Modules\Core\Http\Requests\FormRequest;

final class AddCommentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'min:1'],
            'criterion_uuid' => ['required', 'uuid', 'exists:tour_operator_report_criterias,uuid'],
            'report_uuid' => [
                'required',
                'uuid',
                Rule::exists('tour_operator_reports', 'uuid'),
            ],
        ];
    }
}
