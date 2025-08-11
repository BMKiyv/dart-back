<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\SignVotingResult;

use Illuminate\Support\Facades\DB;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\UseCases\Sign\Signing;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Voting\UseCases\Hotel\Handlers\PerformUpdateBasedOnVoting\PerformUpdateBasedOnVoting;

final class SignVotingResult implements CaseHandler
{
    protected string $rawSign;
    private string $votingUUID;

    public function __construct(string $votingUUID, string $rawSign)
    {
        $this->votingUUID = $votingUUID;
        $this->rawSign = $rawSign;
    }

    public function handle(): void
    {
        $voting = VotingForHotelCategorization::find($this->votingUUID);

        DB::transaction(function () use ($voting) {
            (new Signing($this->rawSign))
                ->setDataOfModel(
                    get_class(new VotingForHotelCategorization),
                    $this->votingUUID,
                    'Result of voting on the categorization application of hotel',
                )
                ->handle();

            $voting->update(['status' => VotingForHotelCategorization::VOTING_STATUS_THE_FINISHED_SIGNED]);

            (new PerformUpdateBasedOnVoting($voting))->handle();
        });
    }
}
