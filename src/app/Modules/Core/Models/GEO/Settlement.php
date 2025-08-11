<?php

namespace App\Modules\Core\Models\GEO;

use App\Modules\Core\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Settlement extends BaseModel
{
    public bool $usePresenter = false;

    protected $table = 'settlements';

    public const TYPE_THE_CITY = 'CITY';
    public const TYPE_THE_URBAN = 'URBAN';
    public const TYPE_THE_VILLAGE = 'VILLAGE';
    public const TYPE_THE_SETTLEMENT = 'SETTLEMENT';
    public const TYPE_THE_CAPITAL_CITY = 'CAPITAL_CITY';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'uuid',
        'name',
        'type',
        'public_name',
        'post_code',
        'katottg',
        'koatuu',
        'district_id',
    ];

    protected $hidden = [
        'uuid',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'post_code' => 'array',
    ];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}
