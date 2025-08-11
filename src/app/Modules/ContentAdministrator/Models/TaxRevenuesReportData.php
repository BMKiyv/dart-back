<?php

namespace App\Modules\ContentAdministrator\Models;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Models\GEO\State;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\Core\Models\TypesTourismActivity;

final class TaxRevenuesReportData extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = true;

    protected $table = 'tax_revenues_reports_data';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "report_uuid",
        "state_katottg",
        "types_tourism_activity_id",
        "taxpayer_type_id",
        "taxpayers_paid_count",
        "sum",
        "quarter",
        "year",
        "from_date",
        "to_date",
        "date_of_receipt",
        "created_at",
        "updated_at",
    ];

    protected $hidden = [
        "created_at",
        "updated_at",
    ];

    protected $casts = [
        'taxpayers_paid_count' => 'int',
        'sum' => 'float',
        'year' => 'int',
        'from_date' => 'date',
        'to_date' => 'date',
        'date_of_receipt' => 'date',
    ];

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_katottg', 'katottg');
    }

    public function typesTourismActivity(): BelongsTo
    {
        return $this->belongsTo(TypesTourismActivity::class, 'types_tourism_activity_id', 'id');
    }
}
