<?php

namespace App\Modules\Hotel\Http\Requests\CategorizationRequest;

use App\Modules\Core\Http\Requests\FormRequest;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use Illuminate\Support\Facades\Auth;

final class AddCategorizationRequestInDraftRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'criterias' => ['array'],
            'criterias.*.uuid' => ['required', 'uuid', 'exists:hotel_categorization_criterias'],
            'criterias.*.value' => ['nullable'],
        ];
    }

    public function checkIfCreationIsAllowed(): void
    {
        $notAllowedCreation = CategorizationApplication::query()
            ->where('user_uuid', Auth::id())
            ->where('filing_status', CategorizationApplication::FILING_STATUS_THE_DRAFT)
            ->exists();

        if($notAllowedCreation) {
            $this->throwValidationException([
                'application' => 'You already have a draft!'
            ]);
        }
    }
}
