<?php

namespace App\Modules\Hotel\Http\Requests\CategorizationRequest;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Modules\Core\Http\Requests\FormRequest;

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
            'categorization_application_uuid' => [
                'required',
                'uuid',
                Rule::exists('hotel_categorization_applications', 'uuid')->where('user_uuid', Auth::id()),
            ],
        ];
    }
}
