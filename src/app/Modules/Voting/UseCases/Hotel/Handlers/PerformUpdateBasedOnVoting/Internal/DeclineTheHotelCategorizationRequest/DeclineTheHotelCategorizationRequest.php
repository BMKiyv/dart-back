<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\PerformUpdateBasedOnVoting\Internal\DeclineTheHotelCategorizationRequest;

use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Core\UseCases\CaseHandler;

final class DeclineTheHotelCategorizationRequest implements CaseHandler
{
    private VotingForHotelCategorization $voting;

    public function __construct(VotingForHotelCategorization $voting)
    {
        $this->voting = $voting;
    }

    public function handle(): void
    {
        /** @var CategorizationApplication $categorizationApplication $ */
        $categorizationApplication = $this->voting->categorizationApplication;

        $categorizationApplication->update([
            'review_status' => CategorizationApplication::REVIEW_STATUS_THE_DECLINED,
        ]);
    }
}
