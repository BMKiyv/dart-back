<?php

namespace App\Modules\Admin\Http\Controllers\Hotel\CategorizationApplication;

use Illuminate\Http\Request;
use Yaro\Jarboe\Table\Fields\Number;
use Yaro\Jarboe\Table\Fields\Text;
use Yaro\Jarboe\Table\Filters\NumberFilter;
use Yaro\Jarboe\Table\Filters\TextFilter;
use App\Modules\Admin\Http\Controllers\AdminController;
use App\Modules\Hotel\Models\Categorization\CategorizationGroup;

final class GroupController extends AdminController
{
    protected function init(): void
    {
        $this->locales([
            'uk',
            'en',
        ]);

        $this->setModel(CategorizationGroup::class);

        //Table
        $this->addColumns([
            Text::make('title')->filter(TextFilter::make()->like())->translatable()->orderable(),
            Number::make('order_position')->filter(NumberFilter::make())->orderable(),
        ]);

        //CRUD
        $this->addFields([
            Text::make('title')->nullable()->translatable(),
            Number::make('order_position'),
        ]);
    }

    public function handleUpdate(Request $request, $uuid)
    {
        $request->validate(
            [
                'order_position' => ['required', 'int', 'unique:hotel_categorization_criterias_groups,order_position,'.$uuid.',uuid'],
            ],
        );

        return parent::handleUpdate($request, $uuid);
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'order_position' => ['required', 'int', 'unique:hotel_categorization_criterias_groups'],
            ],
        );

        return parent::store($request);
    }
}
