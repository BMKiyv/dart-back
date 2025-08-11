<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\InitVoting;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Date;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Voting\Jobs\Hotel\Notify\NotifyParticipantsOfFutureVotingJob;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Voting\UseCases\Hotel\Handlers\InitVoting\Internal\PrepareParticipantsForVoting;
use App\Modules\Voting\UseCases\Hotel\Handlers\InitVoting\Internal\CheckIfCategorizationApplicationIsReadyToVote;

final class InitVoting implements CaseHandler
{
    private VotingForHotelCategorization $voting;
    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): VotingForHotelCategorization
    {
        (new CheckIfCategorizationApplicationIsReadyToVote($this->categorizationApplication))->handle();

        DB::transaction(function () {
            $this->createNewModelTheVoting();

            (new PrepareParticipantsForVoting($this->voting))->handle();
        });

        NotifyParticipantsOfFutureVotingJob::dispatch($this->voting);

        return $this->voting;
    }

    private function createNewModelTheVoting(): void
    {
        $startDateOfVoting = Date::parse($this->categorizationApplication->getAttribute('voting_at'));

        $this->voting = VotingForHotelCategorization::create([
            'hotel_categorization_application_uuid' => $this->categorizationApplication->getAttribute('uuid'),
            'status' => VotingForHotelCategorization::VOTING_STATUS_THE_SCHEDULED,
            'result' => VotingForHotelCategorization::VOTING_RESULT_THE_UNDEFINED,
            'start_date' => $startDateOfVoting,
            'end_date' => $startDateOfVoting->clone()->addDays(config('voting.maximum_number_of_days_to_end_voting')),
        ]);
    }
}
