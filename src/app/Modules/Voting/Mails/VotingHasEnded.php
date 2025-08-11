<?php

namespace App\Modules\Voting\Mails;

use Illuminate\Support\Str;
use App\Modules\Core\Mails\BaseMail;
use App\Modules\Authorization\Models\User;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;

final class VotingHasEnded extends BaseMail
{
    protected User $user;
    protected VotingForHotelCategorization $voting;

    public function __construct(User $user, VotingForHotelCategorization $voting)
    {
        $this->user = $user;
        $this->voting = $voting;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): VotingHasEnded
    {
        return $this->view('voting::mails.voting_has_ended')->with([
            'user' => $this->user->toArray(),
            'hotel' => $this->voting->getRelationValue('categorizationApplication')->hotel->toArray(),
            'voting' => $this->voting,
            'url' => array_merge($this->getAssetsURls(), [
                'result_of_voting' => Str::replace('{uuid}', $this->voting->getAttribute('uuid'), config('voting.link_to_result_of_voting'))
            ]),
        ]);
    }
}
