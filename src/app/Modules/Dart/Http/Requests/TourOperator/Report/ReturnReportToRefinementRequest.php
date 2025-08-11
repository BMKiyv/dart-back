<?php

namespace App\Modules\Dart\Http\Requests\TourOperator\Report;

use Illuminate\Validation\Rule;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\Dart\UseCases\TourOperator\Report\Action\Handlers\GetFlagIndicatingWhetherTheDARTAddedComment;

/**
 * @property $uuid
 */
final class ReturnReportToRefinementRequest extends FormRequest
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

    /**
     * @return array|string[]
     */
    public function messages(): array
    {
        return [
            'uuid.exists' => 'Report must have certain statuses!',
        ];
    }

    public function checkIsAllowed(): void
    {
        $isAllowed = (new GetFlagIndicatingWhetherTheDARTAddedComment($this->uuid))->handle();

        if(! $isAllowed) {
            $this->throwValidationException([
                'uuid' => 'You have not added a comment to the report!',
            ]);
        }
    }
}
