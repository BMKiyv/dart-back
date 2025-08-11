<?php

namespace App\Modules\ContentAdministrator\Http\Requests\Statistics;

use App\Modules\Core\Http\Requests\FormRequest;

final class GetTourismReportsRequest extends FormRequest
{
    /**
     * @return string[][]
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'in:outbound_tourism,inbound_tourism'],
        ];
    }
}
