<?php

namespace App\Modules\TourOperator\Models;

use App\Modules\Core\Models\STD;
use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Models\GEO\State;
use App\Modules\Core\Models\GEO\District;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Models\GEO\Settlement;
use App\Modules\Hotel\Models\KatottgOption;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\Authorization\Models\HasQRCode;
use App\Modules\Authorization\Models\RoleOfUser;
use App\Modules\Registry\Models\Registry;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\Core\Models\SearchingByLikeInTable;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Modules\TourOperator\Presenters\TourOperatorPresenter;

final class TourOperator extends BaseModel implements RoleOfUser, STD, HasQRCode, SearchingByLikeInTable
{
    use UsesUuid;
    use SearchingByLike;

    protected $primaryKey = 'uuid';

    protected string $presenter = TourOperatorPresenter::class;

    protected $table = 'users_with_role_tour_operator';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "head_full_name",
        "license_number",
        "license_file_number",
        "decision_number",
        "date_of_decision",
        "inn_of_licensee",
        "licensee",
        "location_of_the_activity",
        "financial_support_of_the_tour_operator",
        "financial_support_guarantee_amount",
        "financial_support_guarantee_expiry_date",
        "experience_of_the_supervisor",
        "diploma_series",
        "diploma_number",
        "name_of_insurance",
        "name_of_legal_entity",
        "code_main",
        "code_rnokpp",
        "house_type",
        "house_number",
        "building_type",
        "building_number",
        "total_average_employees",
        "street",
        "population_item",
        "state_id",
        "district_id",
        "settlement_id",
        "zip",
        "katottg_id",
        "activity_kinds",
        "record_number",
        "registration",
        "subject_status",
        "date_of_state_registration",
        "subject_status_description",
        "mail_address",
        "qr_code",
        "created_at",
        "updated_at",
    ];

    public function registry(): BelongsTo
    {
        return $this->belongsTo(Registry::class, 'uuid', 'uuid');
    }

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

    public function katottg(): BelongsTo
    {
        return $this->belongsTo(KatottgOption::class);
    }

    public function availabilityInformation(): BelongsToMany
    {
        return $this->belongsToMany(TourOperatorAvailabilityInformation::class, 'tour_operator_availability_information_relation', 'tour_operator_uuid', 'availability_information_option_uuid');
    }

    public function qualificationOfTheSupervisor(): HasMany
    {
        return $this->hasMany(TourOperatorTheQualificationOfSupervisor::class, 'tour_operator_uuid', 'uuid');
    }

    public function typeOfActivity(): BelongsToMany
    {
        return $this->belongsToMany(TourOperatorTheTypeOfActivity::class, 'tour_operator_tourist_activity_relation', 'tour_operator_uuid', 'tourist_activity_option_uuid');
    }
}
