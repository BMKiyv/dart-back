<?php

namespace App\Modules\SecretaryOfTheCommission\UseCases\Hotel\CategorizationApplications\Operation\Handlers;

use Illuminate\Support\Facades\DB;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\UseCases\Sign\Signing;
use App\Modules\Voting\Jobs\Hotel\InitVotingForHotelCategorizationJob;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Hotel\UseCases\CategorizationRequest\Form\CategorizationRequestService;

final class SignVotingDate implements CaseHandler
{
    private string $rawSign;
    private string $categorizationApplicationUUID;

    public function __construct(string $rawSign, string $categorizationApplicationUUID)
    {
        $this->rawSign = $rawSign;
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): CategorizationApplication
    {
        $categorizationApplication = CategorizationApplication::find($this->categorizationApplicationUUID);

        DB::transaction(function () use ($categorizationApplication) {
            (new Signing($this->rawSign))
                ->setDataOfModel(
                    get_class(new CategorizationApplication),
                    $this->categorizationApplicationUUID,
                    'Commission secretary signs the voting date',
                )
                ->handle();

            $categorizationApplication->update([
                'review_status' => CategorizationApplication::REVIEW_STATUS_THE_WAITING_FOR_VOTING,
            ]);

            InitVotingForHotelCategorizationJob::dispatch($categorizationApplication);
        });

        return (new CategorizationRequestService)->getCategorizationApplication($this->categorizationApplicationUUID);
    }
}
