<?php

namespace App\Modules\TourOperator\Models\Report;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class OptionForSelect extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_report_criterion_select_options';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "title",
        "criterion_uuid",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'criterion_uuid',
    ];

    public function criterion(): HasOne
    {
        return $this->hasOne(ReportCriterion::class, 'uuid', 'criterion_uuid');
    }
}
