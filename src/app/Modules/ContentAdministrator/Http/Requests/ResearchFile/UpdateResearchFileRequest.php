<?php

namespace App\Modules\ContentAdministrator\Http\Requests\ResearchFile;

use App\Modules\Core\Http\Requests\FormRequest;

final class UpdateResearchFileRequest extends FormRequest
{
    /**
     * @return string[][]
     */
    public function rules(): array
    {
        return [
            'uuid' => ['required', 'uuid', 'exists:research_files'],
            'title' => ['string'],
            'type' => ['string'],
            'attachment' => ['file', 'max:5000'],
        ];
    }
}
