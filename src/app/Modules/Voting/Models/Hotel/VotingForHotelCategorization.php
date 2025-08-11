<?php

namespace App\Modules\Voting\Models\Hotel;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class VotingForHotelCategorization extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_voting';

    public const NUMBER_OF_PARTICIPANTS_AS_COMMISSIONER = 7;

    public const VOTING_STATUS_THE_SCHEDULED = 'scheduled';
    public const VOTING_STATUS_THE_DECLINED = 'declined';
    public const VOTING_STATUS_THE_IN_PROGRESS = 'in_progress';
    public const VOTING_STATUS_THE_FINISHED_FOR_WAITING_FOR_SIGN = 'finished_waiting_for_sign';
    public const VOTING_STATUS_THE_FINISHED_SIGNED = 'finished_signed';

    public const VOTING_RESULT_THE_UNDEFINED = 'undefined';
    public const VOTING_RESULT_THE_UPGRADE = 'upgrade';
    public const VOTING_RESULT_THE_REVISION = 'revision';
    public const VOTING_RESULT_THE_DOWNGRADE = 'downgrade';
    public const VOTING_RESULT_THE_DECLINED = 'declined';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "hotel_categorization_application_uuid",
        "number",
        "status",
        "result",
        "start_date",
        "end_date",
        "created_at",
        "updated_at",
    ];

    protected $hidden = [
        "created_at",
        "updated_at",
    ];

    protected $casts = [
        "start_date" => 'date',
        "end_date" => 'date',
    ];

    public function categorizationApplication(): HasOne
    {
        return $this->hasOne(CategorizationApplication::class, 'uuid', 'hotel_categorization_application_uuid');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(ParticipantsOfVoting::class, 'hotel_categorization_voting_uuid', 'uuid');
    }
}
