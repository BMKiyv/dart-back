<?php

namespace App\Modules\CertificationAgency\Models;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\Authorization\Models\RoleOfUser;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Modules\Core\Models\SearchingByLikeInTable;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;
use App\Modules\CertificationAgency\Presenters\CertificationAgencyPresenter;

final class CertificationAgency extends BaseModel implements RoleOfUser, SearchingByLikeInTable
{
    use UsesUuid;
    use SearchingByLike;

    protected $primaryKey = 'uuid';

    protected string $presenter = CertificationAgencyPresenter::class;

    protected $table = 'users_with_role_the_certification_agency';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uuid',
        'full_name',
        'phone',
        'working_email',
        'edrpou',
        'created_at',
        'updated_at',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'role_uuid', 'uuid');
    }
}
