<?php

namespace App\Modules\Core\Models\GEO;

use App\Modules\Core\Models\BaseModel;

final class State extends BaseModel
{
    public bool $usePresenter = false;

    protected $table = 'state';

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
        'index',
        'katottg',
        'koatuu',
    ];

    protected $hidden = [
        'uuid',
        'index',
        'created_at',
        'updated_at',
    ];
}
