<?php

namespace App\Modules\Dart\Http\Requests\Hotel\CategorizationApplication;

use Illuminate\Validation\Rule;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Dart\UseCases\Hotel\CategorizationApplications\Operation\Handlers\GetFlagIndicatingWhetherTheDARTAddedComment;

/**
 * @property $uuid
 */
final class ReturnCategorizationApplicationToRefinementRequest extends FormRequest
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
                Rule::exists('hotel_categorization_applications', 'uuid')
                    ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_SUBMITTED)
                    ->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_PENDING_REVIEW),
                Rule::exists('hotel_categorization_application_comments', 'categorization_application_uuid')
            ],
        ];
    }

    /**
     * @return array|string[]
     */
    public function messages(): array
    {
        return [
            'uuid.exists' => 'Categorization application must have certain statuses!',
        ];
    }

    public function checkIsAllowed(): void
    {
        $isAllowed = (new GetFlagIndicatingWhetherTheDARTAddedComment($this->uuid))->handle();

        if(! $isAllowed) {
            $this->throwValidationException([
                'uuid' => 'You have not added a comment to the application!',
            ]);
        }
    }
}
