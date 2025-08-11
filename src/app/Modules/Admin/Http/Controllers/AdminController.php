<?php

namespace App\Modules\Admin\Http\Controllers;

use Illuminate\Support\Str;
use Yaro\Jarboe\Http\Controllers\AbstractTableController;

abstract class AdminController extends AbstractTableController
{
    public function prepareOptionsForBuildingFieldTheSelect(array $options): array
    {
        foreach ($options as $key => $option) {
            $options[$option] = Str::headline($option);

            unset($options[$key]);
        }

        return $options;
    }
}
