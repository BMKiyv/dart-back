<?php

namespace App\Modules\TourOperator\Models\Report\CreatedForm;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\TourOperator\Models\Report\ReportCriterion;

final class Comment extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_report_comments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "user_uuid",
        "report_uuid",
        "criterion_uuid",
        "message",
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'role_uuid', 'user_uuid');
    }

    public function valueOfCriterion(): HasOne
    {
        return $this->hasOne(CriterionValue::class, 'criterion_uuid');
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(ReportCriterion::class, 'report_uuid', 'uuid');
    }
}
