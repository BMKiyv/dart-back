<?php

namespace App\Modules\TourOperator\Models\Report\CreatedForm;

use Spatie\MediaLibrary\HasMedia;
use App\Modules\Core\Models\BaseModel;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\TourOperator\Models\Report\ReportCriterion;

final class CriterionValue extends BaseModel implements HasMedia
{
    use UsesUuid;
    use InteractsWithMedia;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_report_criterias_values';

    public static string $nameOfMediaCollection = 'tour_operator_report_criterias_attachment';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "report_uuid",
        "criterion_uuid",
        "value",
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function optionsFromSelect(): HasMany
    {
        return $this->hasMany(SelectedOptionFromSelect::class, 'criterion_value_uuid');
    }

    public function reportCriterion(): BelongsTo
    {
        return $this->belongsTo(ReportCriterion::class, 'criterion_uuid', 'uuid');
    }
}
