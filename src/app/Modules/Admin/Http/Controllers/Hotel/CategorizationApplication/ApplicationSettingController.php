<?php

namespace App\Modules\Admin\Http\Controllers\Hotel\CategorizationApplication;

use Illuminate\Http\Request;
use Yaro\Jarboe\Table\Fields\Text;
use App\Modules\Admin\Jarboe\Fields\Select;
use App\Modules\Admin\Http\Controllers\AdminController;
use App\Modules\Hotel\Models\Categorization\ApplicationSetting;

final class ApplicationSettingController extends AdminController
{
    protected function init(): void
    {
        $this->locales([
            'uk',
            'en',
        ]);

        $this->setModel(ApplicationSetting::class);

        //Table
        $this->addColumns([
            Text::make('name_of_application')->translatable(),
            Text::make('period'),
        ]);

        //Update
        $this->addFields([
            Text::make('name_of_application')->translatable(),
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
                'name_of_application' => ['required', 'array'],
                'period' => ['required','in:week,month,quarter,year'],
            ],
        );

        return parent::handleUpdate($request, $uuid);
    }
}
