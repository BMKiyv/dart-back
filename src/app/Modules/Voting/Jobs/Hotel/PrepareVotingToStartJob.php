<?php

namespace App\Modules\Voting\Jobs\Hotel;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\Voting\UseCases\Hotel\Handlers\CheckStatus\PrepareVotingToStart;

final class PrepareVotingToStartJob extends BaseJob
{
    public function handle(): void
    {
        (new PrepareVotingToStart)->handle();
    }
}
