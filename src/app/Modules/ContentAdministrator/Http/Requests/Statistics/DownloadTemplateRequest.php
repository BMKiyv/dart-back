<?php

namespace App\Modules\ContentAdministrator\Http\Requests\Statistics;

use App\Modules\Core\Http\Requests\FormRequest;

final class DownloadTemplateRequest extends FormRequest
{
    /**
     * @return string[][]
     */
    public function rules(): array
    {
        return [
            'year' => ['required', 'int'],
            'quarter' => ['required', 'string', 'in:first_quarter,second_quarter,third_quarter,fourth_quarter'],
            'type' => ['required', 'string', 'in:outbound_tourism,inbound_tourism,tax_revenues'],
        ];
    }}
