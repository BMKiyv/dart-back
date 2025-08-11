<?php

namespace App\Modules\Hotel\Models;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;

final class HallOfHotel extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_halls';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "hotel_uuid",
        "hall_area",
        "hall_capacity",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'hotel_uuid',
    ];
}
