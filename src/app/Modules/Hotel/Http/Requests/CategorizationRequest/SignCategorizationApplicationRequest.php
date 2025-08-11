<?php

namespace App\Modules\Hotel\Http\Requests\CategorizationRequest;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Query\Builder;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Hotel\UseCases\CategorizationRequest\Table\Handlers\GetFlagIndicatingWhetherTheUserCreatedAnApplicationInTheCurrentPeriod;

final class SignCategorizationApplicationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'raw_sign' => ['required', 'string'],
            'categorization_application_uuid' => [
                'required',
                'uuid',
                Rule::exists('hotel_categorization_applications', 'uuid')
                    ->where('user_uuid', Auth::id())
                    ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_DRAFT)
                    ->where(function (Builder $builder) {
                        $builder->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT);
                        $builder->orWhere('review_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_SUBMISSION);
                    })
            ],
        ];
    }

    public function checkIsAllowed(): void
    {
        $notAllowedCreation = (new GetFlagIndicatingWhetherTheUserCreatedAnApplicationInTheCurrentPeriod)->handle();

        if($notAllowedCreation) {
            $this->throwValidationException([
                'report' => 'You have already sent a application in the current period!'
            ]);
        }
    }
}
