<?php

namespace App\Modules\Voting\Jobs\Hotel;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\Voting\UseCases\Hotel\Handlers\CheckStatus\CloseVoting;

final class CloseVotingJob extends BaseJob
{
    public function handle(): void
    {
        (new CloseVoting)->handle();
    }
}
