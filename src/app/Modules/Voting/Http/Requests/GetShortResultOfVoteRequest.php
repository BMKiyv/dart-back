<?php

namespace App\Modules\Voting\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Voting\Models\Hotel\ParticipantsOfVoting;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;

/**
 * @property string $voting_uuid
 */
final class GetShortResultOfVoteRequest extends FormRequest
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
                'required',
                'uuid',
                Rule::exists('hotel_categorization_voting', 'uuid')
            ],
        ];
    }

    public function checkIfViewingIsAllowed(): void
    {
        /** @var $user User */
        $user = Auth::user();

        $ignoringRoles = [
            User::ROLE_THE_PRESIDING_COMMISSIONER,
            User::ROLE_THE_DEPUTY_PRESIDING_COMMISSIONER,
            User::ROLE_THE_SECRETARY_OF_THE_COMMISSION,
        ];

        //Ignore checking
        if(in_array($user->getAttribute('role'), $ignoringRoles)) {
            return;
        }

        $notAllowed = !VotingForHotelCategorization::find($this->voting_uuid)
            ->participants()
            ->where('vote', '!=', ParticipantsOfVoting::VOTE_IN_WAITING)
            ->where('user_uuid', $user->getKey())
            ->exists();

        if($notAllowed) {
            $this->throwValidationException([
                'voting_uuid' => 'Not available for viewing!',
            ]);
        }
    }
}
