<?php

namespace App\Modules\TourOperator\Models\Report\CreatedForm;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class History extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_report_history';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "user_uuid",
        "report_uuid",
        "old_status",
        "new_status",
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function report(): HasOne
    {
        return $this->hasOne(Report::class, 'report_uuid');
    }
}
