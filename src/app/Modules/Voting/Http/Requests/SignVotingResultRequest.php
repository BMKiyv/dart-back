<?php

namespace App\Modules\Voting\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;

/**
 * @property $voting_uuid
 */
final class SignVotingResultRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'voting_uuid' => [
                'uuid',
                Rule::exists('hotel_categorization_voting', 'uuid')
                    ->where('status', VotingForHotelCategorization::VOTING_STATUS_THE_FINISHED_FOR_WAITING_FOR_SIGN),
            ],
            'raw_sign' => [
                'required',
                'string',
            ]
        ];
    }

    public function checkIfAllowed(): void
    {
        /** @var $user User */
        $user = Auth::user();

        $availableRoles = [
            User::ROLE_THE_PRESIDING_COMMISSIONER,
            User::ROLE_THE_DEPUTY_PRESIDING_COMMISSIONER,
            User::ROLE_THE_SECRETARY_OF_THE_COMMISSION,
        ];

        if(! in_array($user->getAttribute('role'), $availableRoles)) {
            $this->throwValidationException([
                'user' => 'Not available for sign!',
            ]);
        }

        if(! $user->getAttribute('is_has_ecp')){
            $this->throwValidationException([
                'user' => 'Need to register ECP key!',
            ]);
        }

        $this->checkIfSavedDataAboutANewCertificate();
    }

    private function checkIfSavedDataAboutANewCertificate(): void
    {
        $resultsOfVotingForChecking = [
            VotingForHotelCategorization::VOTING_RESULT_THE_UPGRADE,
            VotingForHotelCategorization::VOTING_RESULT_THE_DOWNGRADE,
        ];

        $voting = VotingForHotelCategorization::find($this->voting_uuid);

        if(in_array($voting->getAttribute('result'), $resultsOfVotingForChecking)) {
            $existsANewCertificate = $voting->getRelationValue('categorizationApplication')
                ->hotel
                ->certificateHistory()
                ->where('created_at', '>=', $voting->getAttributeValue('created_at'))
                ->exists();

            if(! $existsANewCertificate) {
                $this->throwValidationException([
                    'certificate' => 'Need to register a certificate!',
                ]);
            }
        }
    }
}
