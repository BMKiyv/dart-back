<?php

namespace App\Modules\TourOperator\Models\Report;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;

final class ReportRelationWithInternalModel extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_report_criteria_relations_with_internal_model';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "criteria_uuid",
        "column_name_from_tour_operator_model",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
