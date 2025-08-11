<?php

namespace App\Modules\Hotel\Models;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;

final class KatottgOption extends BaseModel
{
    protected $primaryKey = 'id';

    public bool $usePresenter = false;

    protected $table = 'katottg_options';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "id",
        "title",
        "slug",
    ];
}
