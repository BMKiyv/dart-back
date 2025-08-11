<?php

namespace App\Modules\Core\Http\Requests\GEO;

use Illuminate\Support\Facades\Auth;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class GetSettlementsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'district_id' => ['int', 'exists:districts,id'],
        ];
    }
}
