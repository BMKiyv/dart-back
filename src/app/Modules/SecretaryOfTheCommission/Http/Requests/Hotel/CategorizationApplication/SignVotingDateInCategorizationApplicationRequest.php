<?php

namespace App\Modules\SecretaryOfTheCommission\Http\Requests\Hotel\CategorizationApplication;

use App\Modules\Core\Models\Media;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Core\Http\Requests\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property $categorization_application_uuid
 */
final class SignVotingDateInCategorizationApplicationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $this->checkIfExistsScheduleAttachment();

        return [
            'raw_sign' => ['required', 'string'],
            'categorization_application_uuid' => [
                'required',
                'uuid',
                Rule::exists('hotel_categorization_applications', 'uuid')
                    ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_SUBMITTED)
                    ->where('review_status', CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING_DATE_SIGNED),
            ],
        ];
    }

    private function checkIfExistsScheduleAttachment(): void
    {
        $existsScheduleAttachment = Media::query()
            ->where('model_id', $this->categorization_application_uuid)
            ->where('collection_name', CategorizationApplication::$nameOfMediaCollectionForScheduleAttachment)
            ->exists();

        if(! $existsScheduleAttachment) {
            $this->throwValidationException([
                'categorization_application' => 'No uploaded schedule-attachment!'
            ]);
        }
    }
}
