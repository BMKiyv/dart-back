<?php

namespace App\Modules\Voting\Jobs\Hotel;

use App\Modules\Core\Jobs\BaseJob;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Voting\UseCases\Hotel\Handlers\Certificate\Handlers\Handlers\GenerateCertificate\RunGenerateCertificate;

final class GenerateCertificateJob extends BaseJob
{
    private VotingForHotelCategorization $voting;

    public function __construct(VotingForHotelCategorization $voting)
    {
        $this->voting = $voting;
    }

    public function handle(): void
    {
        (new RunGenerateCertificate($this->voting))->handle();
    }
}
