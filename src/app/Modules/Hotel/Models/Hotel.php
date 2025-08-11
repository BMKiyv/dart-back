<?php

namespace App\Modules\Hotel\Models;

use App\Modules\Core\Models\STD;
use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Models\GEO\State;
use App\Modules\Core\Models\GEO\District;
use App\Modules\Core\Models\GEO\Settlement;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\Authorization\Models\HasQRCode;
use App\Modules\Authorization\Models\RoleOfUser;
use App\Modules\Hotel\Presenters\HotelPresenter;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\Core\Models\SearchingByLikeInTable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;

final class Hotel extends BaseModel implements RoleOfUser, STD, HasQRCode, SearchingByLikeInTable
{
    use UsesUuid;
    use SearchingByLike;

    protected $primaryKey = 'uuid';

    protected string $presenter = HotelPresenter::class;

    protected $table = 'users_with_role_the_hotel';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "title",
        "head_full_name",
        "certificate_series",
        "certificate_number",
        "certificate_validity",
        "certificate_term_start",
        "certificate_term_end",
        "notes",
        "star_category",
        "address",
        "rooms_quantity",
        "beds_quantity",
        "quantity",
        "capacity",
        "name_of_legal_entity",
        "code_main",
        "code_main_department",
        "code_rnokpp",
        "house_type",
        "house_number",
        "building_type",
        "building_number",
        "total_number_of_service_personnel",
        "street",
        "building_number",
        "population_item",
        "state_id",
        "district_id",
        "settlement_id",
        "zip",
        "activity_kinds",
        "record_number",
        "registration",
        "subject_status",
        "date_of_state_registration",
        "subject_status_description",
        "total_beds_quantity",
        "mail_address",
        "qr_code",
        "is_registered",
        "created_at",
        "updated_at",
    ];

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function settlement(): BelongsTo
    {
        return $this->belongsTo(Settlement::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'role_uuid', 'uuid');
    }

    public function certificateHistory(): hasMany
    {
        return $this->hasMany(HotelCertificate::class, 'hotel_uuid', 'uuid');
    }

    public function katottg(): BelongsTo
    {
        return $this->belongsTo(KatottgOption::class);
    }

    public function conferenceHalls(): HasMany
    {
        return $this->hasMany(HallOfHotel::class, 'hotel_uuid', 'uuid');
    }
}
