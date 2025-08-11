<?php

namespace App\Modules\Dart\Http\Requests\Hotel\CategorizationApplication;

use Illuminate\Validation\Rule;
use App\Modules\Core\Http\Requests\FormRequest;

final class GetFlagIndicatingWhetherTheDARTAddedCommentRequest extends FormRequest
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
                Rule::exists('hotel_categorization_applications', 'uuid'),
            ],
        ];
    }

}
