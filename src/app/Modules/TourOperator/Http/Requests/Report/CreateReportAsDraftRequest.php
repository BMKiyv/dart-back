<?php

namespace App\Modules\TourOperator\Http\Requests\Report;

use Illuminate\Support\Facades\Auth;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class CreateReportAsDraftRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'criterias' => ['array'],
            'criterias.*.uuid' => ['required', 'uuid', 'exists:tour_operator_report_criterias'],
            'criterias.*.value' => ['nullable'],
        ];
    }

    public function checkIsAllowed(): void
    {
        $notAllowedCreation = Report::query()
            ->where('user_uuid', Auth::id())
            ->where('filing_status', Report::FILING_STATUS_THE_DRAFT)
            ->exists();

        if($notAllowedCreation) {
            $this->throwValidationException([
                'application' => 'You already have a draft!'
            ]);
        }
    }
}
