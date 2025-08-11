<?php

namespace App\Modules\Voting\Mails;

use App\Modules\Core\Mails\BaseMail;
use App\Modules\Authorization\Models\User;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;

final class FutureVoting extends BaseMail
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
    public function build(): FutureVoting
    {
        return $this->view('voting::mails.future_voting')->with([
            'user' => $this->user->toArray(),
            'hotel' => $this->voting->getRelationValue('categorizationApplication')->hotel->toArray(),
            'voting' => $this->voting,
            'url' => $this->getAssetsURls(),
        ]);
    }
}
