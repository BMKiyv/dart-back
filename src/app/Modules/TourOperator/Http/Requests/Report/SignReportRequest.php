<?php

namespace App\Modules\TourOperator\Http\Requests\Report;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Query\Builder;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;
use App\Modules\TourOperator\UseCases\Report\Table\Handlers\GetFlagIndicatingWhetherTheUserCreatedAReportInTheCurrentPeriod;

final class SignReportRequest extends FormRequest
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
            'report_uuid' => [
                'required',
                'uuid',
                Rule::exists('tour_operator_reports', 'uuid')
                    ->where('user_uuid', Auth::id())
                    ->where('filing_status', Report::FILING_STATUS_THE_DRAFT)
                    ->where(function (Builder $builder) {
                        $builder->where('review_status', Report::REVIEW_STATUS_THE_NEEDS_IMPROVEMENT);
                        $builder->orWhere('review_status', Report::REVIEW_STATUS_THE_WAITING_FOR_SUBMISSION);
                    })
            ],
        ];
    }

    public function checkIsAllowed(): void
    {
        $notAllowedCreation = (new GetFlagIndicatingWhetherTheUserCreatedAReportInTheCurrentPeriod)->handle();

        if($notAllowedCreation) {
            $this->throwValidationException([
                'report' => 'You have already sent a report in the current period!'
            ]);
        }
    }
}
