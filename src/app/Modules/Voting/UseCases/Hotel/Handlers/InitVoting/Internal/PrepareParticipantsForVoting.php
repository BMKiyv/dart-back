<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\InitVoting\Internal;

use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\Commissioner\Models\Commissioner;
use App\Modules\Voting\Models\Hotel\ParticipantsOfVoting;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\PresidingCommissioner\Models\PresidingCommissioner;

final class PrepareParticipantsForVoting implements CaseHandler
{
    private VotingForHotelCategorization $voting;

    public function __construct(VotingForHotelCategorization $voting)
    {
        $this->voting = $voting;
    }

    public function handle(): void
    {
        /** @var Collection $participants*/
        $participantsAsCommissioner = Commissioner::query()
            ->inRandomOrder()
            ->limit(VotingForHotelCategorization::NUMBER_OF_PARTICIPANTS_AS_COMMISSIONER)
            ->selectRaw("coalesce('".ParticipantsOfVoting::VOTE_IN_WAITING."', '0') as vote")
            ->selectRaw("coalesce('".ParticipantsOfVoting::COST_OF_VOTE_FROM_COMMISSIONER."', '0') as cost_of_vote")
            ->addSelect('uuid as user_uuid')
            ->get();

       if($participantsAsCommissioner->count() !== VotingForHotelCategorization::NUMBER_OF_PARTICIPANTS_AS_COMMISSIONER) {
           throw new \RuntimeException("Participants not found! Categorization application uuid:{$this->voting->categorizationApplication->getAttribute('uuid')}");
       }

       $this->voting->participants()->sync($participantsAsCommissioner->toArray());
       $this->voting->participants()->create([
           'user_uuid' => PresidingCommissioner::first()->getAttribute('uuid'),
           'vote' => ParticipantsOfVoting::VOTE_IN_WAITING,
           'cost_of_vote' => ParticipantsOfVoting::COST_OF_VOTE_FROM_PRESIDING_COMMISSIONER,
       ]);
    }
}
