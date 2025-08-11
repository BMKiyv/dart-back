<?php

namespace App\Modules\TourOperator\Models\Report;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;

final class CriterionRelation extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_report_criterion_relations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "parent_criterion_uuid",
        "child_criterion_uuid",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
