<?php

namespace App\Modules\ContentAdministrator\Http\Requests\ResearchFile;

use App\Modules\Core\Http\Requests\FormRequest;

final class CreateResearchFileRequest extends FormRequest
{
    /**
     * @return string[][]
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'type' => ['required', 'string'],
            'attachment' => ['required', 'file', 'max:5000'],
        ];
    }
}
