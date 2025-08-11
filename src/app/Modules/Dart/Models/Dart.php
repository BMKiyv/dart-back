<?php

namespace App\Modules\Dart\Models;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Authorization\Models\User;
use App\Modules\Dart\Presenters\DartPresenter;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\Authorization\Models\RoleOfUser;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Modules\Core\Models\SearchingByLikeInTable;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;

final class Dart extends BaseModel implements RoleOfUser, SearchingByLikeInTable
{
    use UsesUuid;
    use SearchingByLike;

    protected $primaryKey = 'uuid';

    protected string $presenter = DartPresenter::class;

    protected $table = 'users_with_role_the_dart';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uuid',
        'full_name',
        'department',
        'position',
        'working_phone_number',
        'working_email',
        'created_at',
        'updated_at',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'role_uuid', 'uuid');
    }
}
