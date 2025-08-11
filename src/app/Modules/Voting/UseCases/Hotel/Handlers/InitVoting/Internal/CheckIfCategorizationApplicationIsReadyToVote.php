<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\InitVoting\Internal;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class CheckIfCategorizationApplicationIsReadyToVote implements CaseHandler
{
    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): void
    {
        $notAllowedToVote = $this->categorizationApplication->getAttribute('review_status') !== CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING;

         if($notAllowedToVote) {
             throw new \RuntimeException("Categorization application uuid:{$this->categorizationApplication->getAttribute('uuid')} not allowed to vote!");
         }
    }
}
