<?php

namespace App\Modules\WebSite\Http\Requests\Statistics;

use App\Modules\Core\Http\Requests\FormRequest;

final class GetStatisticsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'year' => ['required', 'int'],
            'quarter' => ['required', 'string', 'in:first_quarter,second_quarter,third_quarter,fourth_quarter'],
            'type_of_tourism' => ['required', 'string', 'in:outbound_tourism,inbound_tourism'],
            'continents' => ['array'],
            'countries' => ['array'],
        ];
    }
}
