<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\PerformUpdateBasedOnVoting\Internal\DowngradeTheCategorizationRequest;

use App\Modules\Voting\UseCases\Hotel\Handlers\PerformUpdateBasedOnVoting\Internal\ApproveCategorizationRequest\SyncCategorizationRequestWithModelOfHotel;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Voting\Jobs\Hotel\GenerateCertificateJob;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Hotel;

final class DowngradeTheCategorizationRequest implements CaseHandler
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

        /** @var Hotel $hotel $ */
        $hotel = $categorizationApplication->hotel;

        (new SyncCategorizationRequestWithModelOfHotel($hotel, $categorizationApplication))->handle();

        $categorizationApplication->update([
            'review_status' => CategorizationApplication::REVIEW_STATUS_THE_DOWNGRADE,
        ]);

        GenerateCertificateJob::dispatch($this->voting);
    }
}
