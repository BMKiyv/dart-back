<?php

namespace App\Modules\Commissioner\Http\Requests\Hotel\Voting;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Voting\Models\Hotel\ParticipantsOfVoting;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;

final class ToVoteRequest extends FormRequest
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
                    ->where('status', VotingForHotelCategorization::VOTING_STATUS_THE_IN_PROGRESS),

            ],
            'vote' => [
                'required',
                Rule::in([
                    ParticipantsOfVoting::VOTE_FOR_UPGRADE,
                    ParticipantsOfVoting::VOTE_FOR_DECLINED,
                    ParticipantsOfVoting::VOTE_FOR_DOWNGRADE,
                    ParticipantsOfVoting::VOTE_FOR_REVISION,
                ])
            ]
        ];
    }

    public function checkAllowedToVote(): void
    {
        $notAllowed = !VotingForHotelCategorization::find($this->voting_uuid)
            ->participants()
            ->where('vote', ParticipantsOfVoting::VOTE_IN_WAITING)
            ->where('user_uuid', Auth::id())
            ->exists();

        if($notAllowed) {
            $this->throwValidationException([
                'voting_uuid' => 'Not allowed to vote!'
            ]);
        }
    }
}
