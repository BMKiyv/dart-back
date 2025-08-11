<?php

namespace App\Modules\TourOperator\Models\Report\CreatedForm;

use Spatie\MediaLibrary\HasMedia;
use App\Modules\Core\Models\BaseModel;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\TourOperator\Models\TourOperator;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Modules\Core\Models\SearchingByLikeInTable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;

final class Report extends BaseModel implements IReportStatus, SearchingByLikeInTable, HasMedia
{
    use UsesUuid;
    use SearchingByLike;
    use HasTranslations;
    use InteractsWithMedia;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_reports';

    public static string $nameOfMediaCollectionForPDF = 'tour_operator_report_pdf';
    public static string $nameOfMediaCollectionForArchive = 'tour_operator_report_archive';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "number",
        "name",
        "user_uuid",
        "filing_status",
        "review_status",
        "signed_at",
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public array $fieldsForSearchingAsBasic = [
        'number',
        'signed_at',
    ];

    public array $translatable = [
        'name',
    ];

    protected $casts = [
        'signed_at' => 'date',
    ];

    public function criteria(): HasMany
    {
        return $this->hasMany(CriterionValue::class, 'report_uuid');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'report_uuid');
    }

    public function history(): HasOne
    {
        return $this->hasOne(History::class);
    }

    public function tourOperator(): HasOne
    {
        return $this->hasOne(TourOperator::class, 'uuid', 'user_uuid');
    }
}
