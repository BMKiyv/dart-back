<?php

namespace App\Modules\Core\Models\GEO;

use App\Modules\Core\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Country extends BaseModel
{
    public bool $usePresenter = false;

    protected $table = 'countries';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
        'map_id',
        'continent_id',
    ];

   public $timestamps = false;

    public function continent(): BelongsTo
    {
        return $this->belongsTo(Continent::class);
    }
}
