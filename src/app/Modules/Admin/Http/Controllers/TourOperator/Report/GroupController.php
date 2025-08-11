<?php

namespace App\Modules\Admin\Http\Controllers\TourOperator\Report;

use Illuminate\Http\Request;
use Yaro\Jarboe\Table\Fields\Text;
use Yaro\Jarboe\Table\Fields\Number;
use Yaro\Jarboe\Table\Filters\TextFilter;
use Yaro\Jarboe\Table\Filters\NumberFilter;
use App\Modules\Admin\Http\Controllers\AdminController;
use App\Modules\TourOperator\Models\Report\ReportGroup;

final class GroupController extends AdminController
{
    protected function init(): void
    {
        $this->locales([
            'uk',
            'en',
        ]);

        $this->setModel(ReportGroup::class);

        //Table
        $this->addColumns([
            Text::make('title')->filter(TextFilter::make()->like())->translatable()->orderable(),
            Number::make('order_position')->filter(NumberFilter::make())->orderable(),
        ]);

        //CRUD
        $this->addFields([
            Text::make('title')->translatable()->nullable(),
            Number::make('order_position'),
        ]);
    }

    public function handleUpdate(Request $request, $uuid)
    {
        $request->validate(
            [
                'order_position' => ['required', 'int', 'unique:tour_operator_report_criterias_groups,order_position,'.$uuid.',uuid'],
            ],
        );

        return parent::handleUpdate($request, $uuid);
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'order_position' => ['required', 'int', 'unique:tour_operator_report_criterias_groups'],
            ],
        );

        return parent::store($request);
    }
}
