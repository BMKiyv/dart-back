<?php

namespace App\Modules\Admin\Http\Controllers\GEO;

use Illuminate\Http\Request;
use Yaro\Jarboe\Table\Fields\Text;
use App\Modules\Core\Models\GEO\State;
use Yaro\Jarboe\Table\Filters\TextFilter;
use App\Modules\Admin\Http\Controllers\AdminController;

final class StateController extends AdminController
{
    protected function init(): void
    {
        $this->setModel(State::class);

        //Table
        $this->addColumns([
            Text::make('id', 'ID')->filter(TextFilter::make()->like())->orderable(),
            Text::make('name')->filter(TextFilter::make()->like())->orderable(),
            Text::make('public_name')->filter(TextFilter::make()->like())->orderable(),
            Text::make('katottg')->filter(TextFilter::make()->like())->orderable(),
            Text::make('koatuu')->filter(TextFilter::make()->like())->orderable(),
        ]);

        //CRUD
        $this->addFields([
            Text::make('name'),
            Text::make('public_name'),
            Text::make('katottg'),
            Text::make('koatuu'),
        ]);

        $this->removeAction('create');
        $this->removeAction('delete');
    }

    public function handleUpdate(Request $request, $id)
    {
        $this->validateRequest($request);

        return parent::handleUpdate($request, $id);
    }

    public function validateRequest(Request $request): void
    {
        $request->validate(
            [
                'name' => ['required', 'string'],
                'public_name' => ['required', 'string'],
                'katottg' => ['required', 'string'],
                'koatuu' => ['required', 'string'],
            ],
        );
    }
}
