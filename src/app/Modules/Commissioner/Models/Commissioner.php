<?php

namespace App\Modules\Commissioner\Models;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\Authorization\Models\RoleOfUser;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Modules\Core\Models\SearchingByLikeInTable;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;
use App\Modules\Commissioner\Presenters\CommissionerPresenter;

final class Commissioner extends BaseModel implements RoleOfUser, SearchingByLikeInTable
{
    use UsesUuid;
    use SearchingByLike;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected string $presenter = CommissionerPresenter::class;

    protected $table = 'users_with_role_commissioner';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uuid',
        'full_name',
        'identification_number',
        'date_of_birth',
        'term_of_office_start',
        'term_of_office_end',
        'work_place',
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
