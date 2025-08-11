<?php

namespace App\Modules\TourOperator\Http\Requests\Report;

use Illuminate\Validation\Rule;
use App\Modules\Core\Http\Requests\FormRequest;

final class GetCommentsRequest extends FormRequest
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
            ],
        ];
    }
}
