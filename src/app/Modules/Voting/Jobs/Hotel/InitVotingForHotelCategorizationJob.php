<?php

namespace App\Modules\Voting\Jobs\Hotel;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\Voting\UseCases\Hotel\VotingForHotelCategorizationService;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class InitVotingForHotelCategorizationJob extends BaseJob
{
    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(VotingForHotelCategorizationService $service)
    {
        $service->initVoting($this->categorizationApplication);
    }
}
