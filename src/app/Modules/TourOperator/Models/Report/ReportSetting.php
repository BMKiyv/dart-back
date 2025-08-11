<?php

namespace App\Modules\TourOperator\Models\Report;

use App\Modules\Core\Models\BaseModel;
use Spatie\Translatable\HasTranslations;
use App\Modules\Core\Traits\Eloquent\UsesUuid;

final class ReportSetting extends BaseModel
{
    use UsesUuid;
    use HasTranslations;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_report_settings';

    protected array $availablePeriods = [
        'day',
        'week',
        'month',
        'quarter',
        'year',
    ];

    public array $translatable = [
        'name_of_report',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "period",
        "name_of_report",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
