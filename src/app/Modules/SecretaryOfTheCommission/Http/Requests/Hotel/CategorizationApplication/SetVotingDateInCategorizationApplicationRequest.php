<?php

namespace App\Modules\SecretaryOfTheCommission\Http\Requests\Hotel\CategorizationApplication;

use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Core\Http\Requests\FormRequest;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;

/**
 * @property $uuid
 */
final class SetVotingDateInCategorizationApplicationRequest extends FormRequest
{
    private array $rawRules;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $this->rawRules = [
            'uuid' => [
                'required',
                'uuid',
                Rule::exists('hotel_categorization_applications', 'uuid')
                    ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_SUBMITTED)
                    ->where(function (Builder $builder) {
                        $builder->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING_DATE);
                        $builder->orWhere('review_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING_DATE_SIGNED);
                    }),
            ],
            'voting_date' => ['required', 'date', 'after:now'],

            'schedule_attachment' => [
                "file",
                "mimes:jpeg,png,jpg,gif,doc,docx,pdf",
                "max:25000Kb",
            ]
        ];

        $this->checkIfScheduleAttachmentIsNeeded();

        return $this->rawRules;
    }

    private function checkIfScheduleAttachmentIsNeeded(): void
    {
        $needToCheck = CategorizationApplication::query()->where('uuid', $this->uuid)
            ->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING_DATE)
            ->exists();

        if($needToCheck) {
            $this->rawRules['schedule_attachment'][] = 'required';
        }
    }
}
