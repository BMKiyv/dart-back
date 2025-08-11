<?php

namespace App\Modules\ContentAdministrator\Models;

use Spatie\MediaLibrary\HasMedia;
use App\Modules\Core\Models\BaseModel;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\Core\Models\SearchingByLikeInTable;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;

final class TourismReport extends BaseModel implements SearchingByLikeInTable, HasMedia
{
    use UsesUuid;
    use SearchingByLike;
    use InteractsWithMedia;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tourism_reports';

    public static string $nameOfMediaCollectionForTourismReport = 'tourism_report';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "type",
        "quarter",
        "year",
        "from_date",
        "to_date",
        "created_at",
        "updated_at",
    ];

    protected $hidden = [
        "created_at",
        "updated_at",
    ];

    public function data(): HasMany
    {
        return $this->hasMany(TourismReportData::class, 'report_uuid');
    }

    public function taxRevenuesData(): HasMany
    {
        return $this->hasMany(TaxRevenuesReportData::class, 'report_uuid');
    }
}
