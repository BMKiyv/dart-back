<?php

namespace App\Modules\DeputyPresidingCommissioner\Http\Requests\Hotel\CategorizationApplication\Comment;

use Illuminate\Validation\Rule;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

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
            'criterion_uuid' => ['required', 'uuid', 'exists:hotel_categorization_criterias,uuid'],
            'categorization_application_uuid' => [
                'required',
                'uuid',
                Rule::exists('hotel_categorization_applications', 'uuid')
                    ->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING),
            ],
        ];
    }
}
