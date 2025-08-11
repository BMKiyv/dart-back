<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Edit;

use Illuminate\Support\Facades\DB;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\UseCases\Sign\Signing;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;
use App\Modules\Hotel\Jobs\Notify\NotifyDartOfANewCategorizationApplication;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Hotel\Jobs\CreateAnArchiveOfTheSubmittedCategorizationApplicationJob;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\GetCategorizationApplication;

final class SignCategorizationRequest implements CaseHandler
{
    private string $rawSign;
    private string $categorizationApplicationUUID;
    public CategorizationApplication $categorizationApplication;

    public function __construct(string $rawSign, string $categorizationApplicationUUID)
    {
        $this->rawSign = $rawSign;
        $this->categorizationApplicationUUID = $categorizationApplicationUUID;
    }

    public function handle(): CategorizationApplication
    {
        $this->categorizationApplication = CategorizationApplication::find($this->categorizationApplicationUUID);

        $this->checkRequest();

        DB::transaction(function () {
            (new Signing($this->rawSign))
                ->setDataOfModel(
                    get_class(new CategorizationApplication),
                    $this->categorizationApplicationUUID,
                    'The hotel signs its application',
                )
                ->handle();

            $this->updateStatusInModel();

            CreateAnArchiveOfTheSubmittedCategorizationApplicationJob::dispatch($this->categorizationApplication);
        });

        NotifyDartOfANewCategorizationApplication::dispatch($this->categorizationApplication);

        return (new GetCategorizationApplication($this->categorizationApplicationUUID))->handle();
    }

    private function updateStatusInModel(): void
    {
        $this->categorizationApplication->update([
            'submitted_at' => now(),
            'filing_status' => CategorizationApplication::FILING_STATUS_THE_SUBMITTED,
            'review_status' => CategorizationApplication::REVIEW_STATUS_THE_PENDING_REVIEW,
            'is_signed' => true,
        ]);
    }

    private function checkRequest(): void
    {
        $numberOfCompletedRequiredCriteria = CategorizationCriterion::whereIn('uuid', $this->categorizationApplication->criteria()->pluck('categorization_criterion_uuid'))->whereRaw('validation ?? ?', ['required'])->count();
        $numberOfAllRequiredCriteriaForCreatingRequest = CategorizationCriterion::query()->whereRaw('validation ?? ?', ['required'])->count();

        if($numberOfCompletedRequiredCriteria !== $numberOfAllRequiredCriteriaForCreatingRequest) {
            (new FormRequest)->throwValidationException(['criteria' => 'All required criteria must be filled!']);
        }
    }
}
