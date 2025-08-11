<?php

namespace App\Modules\Authorization\Models;

use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\Core\Traits\Eloquent\Presenter;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Foundation\Auth\User as Authenticate;
use App\Modules\Authorization\Presenters\UserPresenter;

final class User extends Authenticate implements JWTSubject
{
    use UsesUuid;
    use Presenter;
    use Notifiable;

    protected $primaryKey = 'role_uuid';

    protected string $presenter = UserPresenter::class;

    protected $table = 'users';

    public const ROLE_THE_DART = 'dart';
    public const ROLE_THE_ACCESS_ADMINISTRATOR = 'access_administrator';
    public const ROLE_THE_CONTENT_ADMINISTRATOR = 'content_administrator';
    public const ROLE_THE_PRESIDING_COMMISSIONER = 'presiding_commissioner';
    public const ROLE_THE_DEPUTY_PRESIDING_COMMISSIONER = 'deputy_presiding_commissioner';
    public const ROLE_THE_SECRETARY_OF_THE_COMMISSION = 'secretary_of_the_commission';
    public const ROLE_THE_COMMISSIONER = 'commissioner';
    public const ROLE_THE_TOUR_OPERATOR = 'tour_operator';
    public const ROLE_THE_HOTEL = 'hotel';
    public const ROLE_THE_CERTIFICATION_AGENCY = 'certification_agency';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'role_uuid',
        'email',
        'password',
        'role',
        'is_activate_authorization_by_ecp',
        'is_has_ecp',
        'is_active',
        'created_at',
        'updated_at',
    ];

    public function role(): MorphTo
    {
        return $this->morphTo('role', 'role', 'role_uuid');
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
