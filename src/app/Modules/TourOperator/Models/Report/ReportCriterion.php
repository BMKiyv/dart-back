<?php

namespace App\Modules\TourOperator\Models\Report;

use App\Modules\Core\Models\BaseModel;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Modules\TourOperator\Models\Report\CreatedForm\IReportStatus;

final class ReportCriterion extends BaseModel implements IReportStatus, ICriterionType
{
    use UsesUuid;
    use SoftDeletes;
    use HasTranslations;
    use ShowForCreatedReport;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_report_criterias';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "subgroup_uuid",
        "order_position",
        "title",
        "mask",
        "type",
        "classnames",
        "validation",
    ];

    protected $casts = [
        'validation' => 'json',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public array $translatable = [
        'title',
    ];

    public function subgroup(): BelongsTo
    {
        return $this->belongsTo(ReportSubgroup::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(OptionForSelect::class, 'criterion_uuid');
    }

    public function relations(): HasMany
    {
        return $this->hasMany(CriterionRelation::class, 'parent_criterion_uuid');
    }

    public function relatedCriteria(): HasManyThrough
    {
        return $this->hasManyThrough(
            __CLASS__,
            CriterionRelation::class,
            'parent_criterion_uuid',
            'uuid',
            'uuid',
            'child_criterion_uuid',
            'relations'
        );
    }

    public function relationWithModelTheTourOperator(): HasOne
    {
        return $this->hasOne(ReportRelationWithInternalModel::class, 'criteria_uuid');
    }
}
