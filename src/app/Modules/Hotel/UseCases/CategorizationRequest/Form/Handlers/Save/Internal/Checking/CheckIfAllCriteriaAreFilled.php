<?php

namespace App\Modules\Hotel\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\Checking;

use Illuminate\Support\Collection;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;
use App\Modules\Hotel\DTO\CategorizationRequest\SaveHotelCategorizationRequestDTO;

final class CheckIfAllCriteriaAreFilled implements CaseHandler
{
    private SaveHotelCategorizationRequestDTO $categorizationRequestDTO;

    public function __construct(SaveHotelCategorizationRequestDTO $categorizationRequestDTO)
    {
        $this->categorizationRequestDTO = $categorizationRequestDTO;
    }

    public function handle(): void
    {
        $criteriaFromRequest = Collection::make($this->categorizationRequestDTO->criterias)->pluck('uuid')->toArray();

        $numberOfCompletedCriteria = CategorizationCriterion::whereIn('uuid', $criteriaFromRequest)->whereRaw('validation ?? ?', ['required'])->count();
        $numberOfAllRequiredCriteriaForCreatingRequest = CategorizationCriterion::query()->whereRaw('validation ?? ?', ['required'])->count();

        if($numberOfCompletedCriteria !== $numberOfAllRequiredCriteriaForCreatingRequest) {
            (new FormRequest)->throwValidationException(['criteria' => 'All required criteria must be filled!']);
        }
    }
}
