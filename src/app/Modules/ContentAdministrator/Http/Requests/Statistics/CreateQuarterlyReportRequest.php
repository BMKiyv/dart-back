<?php

namespace App\Modules\ContentAdministrator\Http\Requests\Statistics;

use App\Modules\Core\Http\Requests\FormRequest;

final class CreateQuarterlyReportRequest extends FormRequest
{
    /**
     * @return string[][]
     */
    public function rules(): array
    {
        return [
            'year' => ['required', 'int'],
            'quarter' => ['required', 'string', 'in:first_quarter,second_quarter,third_quarter,fourth_quarter'],
            'tourism_report' => ['required', 'file', 'mimes:xlsx', 'max:5000'],
            'type' => ['required', 'string', 'in:outbound_tourism,inbound_tourism,tax_revenues'],
        ];
    }
}
