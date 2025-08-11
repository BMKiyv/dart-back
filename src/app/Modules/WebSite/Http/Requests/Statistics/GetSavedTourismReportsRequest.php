<?php

namespace App\Modules\WebSite\Http\Requests\Statistics;

use App\Modules\Core\Http\Requests\FormRequest;

final class GetSavedTourismReportsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'type_of_tourism' => ['required', 'string', 'in:outbound_tourism,inbound_tourism,tax_revenues'],
        ];
    }
}
