<?php

namespace App\Modules\Authorization\Models;

use App\Modules\Core\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class UserAuthorizationByECP extends BaseModel
{
    protected $primaryKey = 'user_uuid';

    protected $keyType = 'string';

    public bool $usePresenter = false;

    public $timestamps = null;

    protected $table = 'users_authorization_by_ecp';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_uuid',
        'key',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'role_uuid', 'user_uuid');
    }
}
