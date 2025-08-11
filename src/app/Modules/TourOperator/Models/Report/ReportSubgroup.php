<?php

namespace App\Modules\TourOperator\Models\Report;

use App\Modules\Core\Models\BaseModel;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\Core\Traits\Eloquent\SoftDeleteRelationships;

final class ReportSubgroup extends BaseModel
{
    use UsesUuid;
    use SoftDeletes;
    use HasTranslations;
    use ShowForCreatedReport;
    use SoftDeleteRelationships;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_report_criterias_subgroups';

    protected static array $relationsToCascade = [
        'criterias',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "title",
        "group_uuid",
        "level",
        "order_position",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'level'
    ];

    public array $translatable = [
        'title',
    ];

    public function criterias(): HasMany
    {
        return $this->hasMany(ReportCriterion::class, 'subgroup_uuid');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(ReportGroup::class);
    }
}
