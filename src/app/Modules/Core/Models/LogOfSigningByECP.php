<?php

namespace App\Modules\Core\Models;

use App\Modules\Authorization\Models\User;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class LogOfSigningByECP extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'logs_of_signing_by_ecp';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uuid',
        'user_uuid',
        'model_of_signing',
        'model_of_signing_uuid',
        'description',
        'unique_key',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'role_uuid', 'user_uuid');
    }
}
