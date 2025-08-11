<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\Checking;

use Illuminate\Support\Collection;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\SaveHotelCategorizationRequestDTO;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\CertificationAgency\Presenters\Categorization\StructureForRenderingForm\CategorizationApplicationPresenter;
use Illuminate\Support\Facades\Auth;

final class CheckIfAllCriteriaAreFilled implements CaseHandler
{
    private SaveHotelCategorizationRequestDTO $categorizationRequestDTO;

    public function __construct(SaveHotelCategorizationRequestDTO $categorizationRequestDTO)
    {
        $this->categorizationRequestDTO = $categorizationRequestDTO;
    }

    public function handle(): void
    {
        $categorizationApplication = (new CategorizationApplication)->setPresenterClass(CategorizationApplicationPresenter::class)
                                      ->where([
                                          'user_uuid' => $this->categorizationRequestDTO->hotel_uuid,
                                          'certification_agency_uuid' => Auth::id(),
                                      ])
                                      ->first();
        
        $validatedCriterias = [];

        $criteriaFromRequest = Collection::make($this->categorizationRequestDTO->criterias)->pluck('uuid')->toArray();
      
        if($categorizationApplication) {
            $criterias = json_decode(json_encode($categorizationApplication), true)['criteria'];

            $completedCriteria = CategorizationCriterion::whereIn('uuid', $criteriaFromRequest)->whereRaw('validation ?? ?', ['required'])->get()->pluck('uuid');
            $allRequiredCriteriaForCreatingRequest = CategorizationCriterion::query()->whereRaw('validation ?? ?', ['required'])->get();

            $validatedCriterias = [...$completedCriteria->toArray()];

            foreach($allRequiredCriteriaForCreatingRequest as $criteria) {
                if(in_array($criteria->uuid, $validatedCriterias)) {
                    continue;
                } else {
                    foreach($criterias as $categorizationApplicationCriteria) {
                        if($criteria->uuid === $categorizationApplicationCriteria['categorization_criterion_uuid'] && $categorizationApplicationCriteria['value']) {
                            $validatedCriterias[] = $categorizationApplicationCriteria['categorization_criterion_uuid'];
                            break;
                        }
                    }
                }
            }

            if(count($validatedCriterias) !== count($allRequiredCriteriaForCreatingRequest)) {
                (new FormRequest)->throwValidationException(['criteria' => 'All required criteria must be filled!']);
            }
        } else {
            $numberOfCompletedCriteria = CategorizationCriterion::whereIn('uuid', $criteriaFromRequest)->whereRaw('validation ?? ?', ['required'])->count();
            $numberOfAllRequiredCriteriaForCreatingRequest = CategorizationCriterion::query()->whereRaw('validation ?? ?', ['required'])->count();
    
            if($numberOfCompletedCriteria !== $numberOfAllRequiredCriteriaForCreatingRequest) {
                (new FormRequest)->throwValidationException(['criteria' => 'All required criteria must be filled!']);
            }
        }
    }
}
