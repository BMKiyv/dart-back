<?php

namespace App\Modules\Core\Models\GEO;

use App\Modules\Core\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class District extends BaseModel
{
    public bool $usePresenter = false;

    protected $table = 'districts';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'uuid',
        'name',
        'public_name',
        'katottg',
        'koatuu',
        'state_id',
    ];

    protected $hidden = [
        'uuid',
        'created_at',
        'updated_at',
    ];

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }
}
