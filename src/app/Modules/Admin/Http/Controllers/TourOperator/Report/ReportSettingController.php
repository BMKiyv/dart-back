<?php

namespace App\Modules\Admin\Http\Controllers\TourOperator\Report;

use Illuminate\Http\Request;
use Yaro\Jarboe\Table\Fields\Text;
use App\Modules\Admin\Jarboe\Fields\Select;
use App\Modules\Admin\Http\Controllers\AdminController;
use App\Modules\TourOperator\Models\Report\ReportSetting;

final class ReportSettingController extends AdminController
{
    protected function init(): void
    {
        $this->locales([
            'uk',
            'en',
        ]);

        $this->setModel(ReportSetting::class);

        //Table
        $this->addColumns([
            Text::make('name_of_report')->translatable(),
            Text::make('period'),
        ]);

        //Update
        $this->addFields([
            Text::make('name_of_report')->translatable(),
            Select::make('period')->options(
                [
                    'week' => 'Week',
                    'month' =>'Month',
                    'quarter' => 'Quarter',
                    'year' => 'Year',
                ],
            )
        ]);

        $this->removeAction('create');
        $this->removeAction('delete');
    }

    public function handleUpdate(Request $request, $uuid)
    {
        $request->validate(
            [
                'name_of_report' => ['required', 'array'],
                'period' => ['required','in:week,month,quarter,year'],
            ],
        );

        return parent::handleUpdate($request, $uuid);
    }
}
