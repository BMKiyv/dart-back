<?php

namespace App\Modules\Admin\Http\Controllers\Hotel\CategorizationApplication;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yaro\Jarboe\Table\Fields\Number;
use Yaro\Jarboe\Table\Fields\Text;
use App\Modules\Admin\Jarboe\Fields\Tags;
use Yaro\Jarboe\Table\Filters\NumberFilter;
use Yaro\Jarboe\Table\Filters\SelectFilter;
use Yaro\Jarboe\Table\Filters\TextFilter;
use App\Modules\Admin\Jarboe\Fields\Select;
use App\Modules\Admin\Http\Controllers\AdminController;
use App\Modules\TourOperator\Models\Report\ReportCriterion;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;
use App\Modules\Admin\Jarboe\Fields\Customized\FieldForRelationWithModelTheSTD;

final class CategorizationCriterionController extends AdminController
{
    protected function init(): void
    {
        $this->locales([
            'uk',
            'en',
        ]);

        $this->setModel(CategorizationCriterion::class);

        //Table
        $this->addColumns([
            Text::make('title')->filter(TextFilter::make()->like())->orderable()->translatable(),
            Select::make('subgroup_uuid', 'Subgroup')->relation('subgroup', 'title')->type(Select::SELECT_2)->filter(SelectFilter::make())->orderable(),
            Number::make('order_position')->filter(NumberFilter::make())->orderable(),
            Select::make('type')->options(
                [
                    ReportCriterion::TYPE_THE_TEXT => 'text',
                    ReportCriterion::TYPE_THE_TEXTAREA => 'textarea',
                    ReportCriterion::TYPE_THE_RATING => 'rating',
                    ReportCriterion::TYPE_THE_NUMBER => 'number',
                    ReportCriterion::TYPE_THE_SWITCHER => 'switcher',
                    ReportCriterion::TYPE_THE_SELECT => 'select',
                    ReportCriterion::TYPE_THE_IMAGE => 'image',
                    ReportCriterion::TYPE_THE_IMAGES => 'images',
                    ReportCriterion::TYPE_THE_FILE => 'file',
                    ReportCriterion::TYPE_THE_FILES => 'files',
                ],
            )->type(Select::SELECT_2)->filter(SelectFilter::make())->orderable(),
            Select::make('classnames')->options(
                [
                    'full-row' => 'full-row',
                    'one-third-row' => 'one-third-row',
                    'two-third-row' => 'two-third-row',
                ],
            )->type(Select::SELECT_2)->filter(SelectFilter::make())->orderable(),
            Select::make('mask')->options(
                [
                    'phone' => 'phone',
                    'fax' => 'fax',
                    'peoples' => 'peoples',
                    'kilometers' => 'kilometers',
                ],
            )->type(Select::SELECT_2)->filter(SelectFilter::make())->orderable(),
        ]);

        $this->addTab('Main', [
            Text::make('title')->translatable(),
            Select::make('subgroup_uuid', 'Subgroup')->relation('subgroup', 'title')->type(Select::SELECT_2),
            Number::make('order_position'),
            Select::make('type')->options(
                [
                    ReportCriterion::TYPE_THE_TEXT => 'text',
                    ReportCriterion::TYPE_THE_TEXTAREA => 'textarea',
                    ReportCriterion::TYPE_THE_RATING => 'rating',
                    ReportCriterion::TYPE_THE_NUMBER => 'number',
                    ReportCriterion::TYPE_THE_SWITCHER => 'switcher',
                    ReportCriterion::TYPE_THE_SELECT => 'select',
                    ReportCriterion::TYPE_THE_IMAGE => 'image',
                    ReportCriterion::TYPE_THE_IMAGES => 'images',
                    ReportCriterion::TYPE_THE_FILE => 'file',
                    ReportCriterion::TYPE_THE_FILES => 'files',
                ],
            )->type(Select::SELECT_2),
            Select::make('classnames')->options(
                [
                    'full-row' => 'full-row',
                    'one-third-row' => 'one-third-row',
                    'two-third-row' => 'two-third-row',
                ],
            )->type(Select::SELECT_2),
            Select::make('mask')->options(
                [
                    'phone' => 'phone',
                    'fax' => 'fax',
                    'peoples' => 'peoples',
                    'kilometers' => 'kilometers',
                ],
            )->type(Select::SELECT_2)->nullable(),
            Select::make('validation')->options(
                [
                    'required' => 'required',
                    'string' => 'string',
                    'int' => 'int',
                    'file' => 'file',
                    'mimes:jpeg,png,jpg,gif,doc,docx,pdf' => 'mimes:jpeg,png,jpg,gif,doc,docx,pdf',
                    'max:5000Kb' => 'max:5000Kb',
                    'max:25000Kb' => 'max:25000Kb',
                ],
            )->type(Select::SELECT_2)->multiple(),
            FieldForRelationWithModelTheSTD::make('column_name_from_hotel_model', 'Field for relation with model the hotel')->options(
                $this->prepareOptionsForBuildingFieldTheSelect([
                    "star_category",
                    "address",
                    "rooms_quantity",
                    "beds_quantity",
                    "quantity",
                    "capacity",
                    "name_of_legal_entity",
                    "code_main",
                    "code_main_department",
                    "code_rnokpp",
                    "house_type",
                    "house_number",
                    "building_type",
                    "building_number",
                    "total_number_of_service_personnel",
                    "street",
                    "building_number",
                    "population_item",
                    "zip",
                    "activity_kinds",
                    "record_number",
                    "registration",
                    "subject_status",
                    "date_of_state_registration",
                    "subject_status_description",
                    "total_beds_quantity",
                    "mail_address",
                ]),
            )->type(Select::SELECT_2)->relation('relationWithModelTheHotel', 'column_name_from_hotel_model')->nullable(),
        ]);

        $this->addTab('For type is number', [
            Select::make('relations', 'Sum of')
                ->relation('relatedCriteria', 'title')
                ->addCondition(function ($query) {
                    $query->where('type', 'number');
                })
                ->type(Select::SELECT_2)
                ->multiple(),
        ]);

        $this->addTab('For type is select', [
            Tags::make('options')
                ->relation('options', 'title')
        ]);
    }

    public function handleUpdate(Request $request, $uuid)
    {
        $request->validate(
            [
                'uuid' => ['uuid'],
                'type' => ['required', 'string'],
                'title' => ['required'],
                'order_position' => [
                    'required',
                    'int',
                    Rule::unique('hotel_categorization_criterias')->where(function ($query) use ($uuid, $request) {
                        return $query->where('subgroup_uuid', $request->get('subgroup_uuid'))->where('uuid', '!=', $uuid);
                    }),
                ],
            ],
        );

        if($request->get('type') !== 'number') {
            $request->merge(['relations' => []]);
        }

        if($request->get('type') !== 'select') {
            $request->merge(['options' => []]);
        }

        return parent::handleUpdate($request, $uuid);
    }

    public function handleDelete(Request $request, $uuid)
    {
        if(in_array($uuid, config('hotel_application_settings.criteria_forbidden_for_deletion'))) {
            return response()->json([
                'message' => __('jarboe::common.list.force_delete_failed'),
            ], 422);
        } else {
            return parent::handleDelete($request, $uuid);
        }
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'title' => ['required'],
                'order_position' => [
                    'required',
                    'int',
                    Rule::unique('hotel_categorization_criterias')->where(function ($query) use ($request) {
                        return $query->where('subgroup_uuid', $request->get('subgroup_uuid'));
                    }),
                ],
            ],
        );

        if($request->get('type') !== 'select') {
            $request->merge(['options' => []]);
        }

        if($request->get('type') !== 'number') {
            $request->merge(['relations' => []]);
        }

        return parent::store($request);
    }
}
