<?php

namespace App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Operation;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Operation\Handlers\SetVotingDate;
use App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Operation\Handlers\SignVotingDate;
use App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Operation\Handlers\GetCategorizationApplication;

final class CategorizationApplicationService
{
    public function getCategorizationApplication(string $categorizationApplicationUUID): CategorizationApplication
    {
        return (new GetCategorizationApplication($categorizationApplicationUUID))->handle();
    }

    public function setVotingDate(
        string $categorizationApplicationUUID,
        Carbon $votingDate,
        ?UploadedFile $scheduleAttachment = null
    ): CategorizationApplication
    {
        return (new SetVotingDate($categorizationApplicationUUID, $votingDate, $scheduleAttachment))->handle();
    }

    public function signVotingDate(string $rawSign, string $categorizationApplicationUUID): CategorizationApplication
    {
        return (new SignVotingDate($rawSign, $categorizationApplicationUUID))->handle();
    }
}
