<?php

namespace App\Modules\Admin\Http\Controllers\TourOperator\Report;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yaro\Jarboe\Table\Fields\Checkbox;
use Yaro\Jarboe\Table\Fields\Number;
use Yaro\Jarboe\Table\Fields\Select;
use Yaro\Jarboe\Table\Fields\Text;
use Yaro\Jarboe\Table\Filters\CheckboxFilter;
use Yaro\Jarboe\Table\Filters\NumberFilter;
use Yaro\Jarboe\Table\Filters\SelectFilter;
use Yaro\Jarboe\Table\Filters\TextFilter;
use App\Modules\Admin\Http\Controllers\AdminController;
use App\Modules\TourOperator\Models\Report\ReportSubgroup;

final class SubGroupController extends AdminController
{
    protected function init(): void
    {
        $this->locales([
            'uk',
            'en',
        ]);

        $this->setModel(ReportSubgroup::class);

        //Table
        $this->addColumns([
            Text::make('title')->filter(TextFilter::make()->like())->orderable()->translatable(),
            Select::make('group')->relation('group', 'title')->type(Select::SELECT_2)->filter(SelectFilter::make())->orderable(),
            Checkbox::make('level')->filter(CheckboxFilter::make())->orderable(),
            Number::make('order_position')->filter(NumberFilter::make())->orderable(),
        ]);

        //CRUD
        $this->addFields([
            Text::make('title')->translatable()->nullable(),
            Select::make('group_uuid', 'Group')->relation('group', 'title')->type(Select::SELECT_2),
            Checkbox::make('level')->default(false),
            Number::make('order_position'),
        ]);
    }

    public function handleUpdate(Request $request, $uuid)
    {
        $request->validate(
            [
                'order_position' => [
                    'required',
                    'int',
                    Rule::unique('tour_operator_report_criterias_subgroups')->where(function ($query) use ($uuid, $request) {
                        return $query->where('group_uuid', $request->get('group_uuid'))->where('uuid', '!=', $uuid);
                    }),
                ],
            ],
        );

        return parent::handleUpdate($request, $uuid);
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'order_position' => ['required', 'int', 'unique:tour_operator_report_criterias_subgroups'],
            ],
        );

        return parent::store($request);
    }
}
