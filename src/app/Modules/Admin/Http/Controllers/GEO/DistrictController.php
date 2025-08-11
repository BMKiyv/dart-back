<?php

namespace App\Modules\Admin\Http\Controllers\GEO;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yaro\Jarboe\Table\Fields\Select;
use Yaro\Jarboe\Table\Fields\Text;
use App\Modules\Core\Models\GEO\District;
use Yaro\Jarboe\Table\Filters\SelectFilter;
use Yaro\Jarboe\Table\Filters\TextFilter;
use App\Modules\Admin\Http\Controllers\AdminController;

final class DistrictController extends AdminController
{
    protected function init(): void
    {
        $this->setModel(District::class);

        //Table
        $this->addColumns([
            Text::make('id', 'ID')->filter(TextFilter::make()->like())->orderable(),
            Text::make('name')->filter(TextFilter::make()->like())->orderable(),
            Text::make('public_name')->filter(TextFilter::make()->like())->orderable(),
            Select::make('state')->relation('state', 'public_name')->type(Select::SELECT_2)->filter(SelectFilter::make())->orderable(),
            Text::make('katottg')->filter(TextFilter::make()->like())->orderable(),
            Text::make('koatuu')->filter(TextFilter::make()->like())->orderable(),
        ]);

        //CRUD
        $this->addFields([
            Text::make('name'),
            Text::make('public_name'),
            Select::make('state_id','State')->relation('state', 'public_name')->type(Select::SELECT_2),
            Text::make('katottg'),
            Text::make('koatuu'),
        ]);

        $this->removeAction('delete');
    }

    public function store(Request $request)
    {
        $this->crud()->addField(Text::make('uuid'));

        $request->merge(['uuid' => Str::uuid()]);

        $this->validateRequest($request);

        return parent::store($request);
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
                'state_id' => ['required', 'string'],
                'katottg' => ['required', 'string'],
                'koatuu' => ['required', 'string'],
            ],
        );
    }
}
