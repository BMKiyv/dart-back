<?php

namespace App\Modules\ContentAdministrator\Models;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Models\GEO\Country;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class TourismReportData extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tourism_report_data';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "report_uuid",
        "country_id",
        "number_of_tourists",
        "growth_percentage",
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

    protected $casts = [
        'number_of_tourists' => 'int',
        'year' => 'int',
        'from_date' => 'date',
        'to_date' => 'date',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
