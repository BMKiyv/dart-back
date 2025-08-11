<?php

namespace App\Modules\TourOperator\Models\Report;

use App\Modules\Core\Models\BaseModel;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\Core\Traits\Eloquent\SoftDeleteRelationships;

final class ReportGroup extends BaseModel
{
    use UsesUuid;
    use SoftDeletes;
    use HasTranslations;
    use ShowForCreatedReport;
    use SoftDeleteRelationships;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_report_criterias_groups';

    protected static array $relationsToCascade = [
        'subgroups',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "title",
        "order_position",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public array $translatable = [
        'title',
    ];

    public function subgroups(): HasMany
    {
        return $this->hasMany(ReportSubgroup::class, 'group_uuid');
    }
}
