<?php

namespace App\Modules\WebSite\Http\Requests\Registry\STD;

use Illuminate\Validation\Rule;
use App\Modules\Registry\Models\Registry;
use App\Modules\Core\Http\Requests\FormRequest;

final class GetSTDTheTourOperatorRequest extends FormRequest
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
                Rule::exists((new Registry)->getTable(), 'uuid')->where('type', Registry::TYPE_STD_TOUR_OPERATOR),
            ],
        ];
    }
}
