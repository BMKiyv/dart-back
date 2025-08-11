<?php

namespace App\Modules\Voting\Models\Hotel;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Modules\Core\Models\SearchingByLikeInTable;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;

final class ParticipantsOfVoting extends BaseModel implements SearchingByLikeInTable
{
    use UsesUuid;
    use SearchingByLike;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_voting_participants';

    public const VOTE_IN_WAITING = 'in_waiting';

    public const VOTE_FOR_UPGRADE = 'upgrade';
    public const VOTE_FOR_DOWNGRADE = 'downgrade';
    public const VOTE_FOR_DECLINED = 'declined';
    public const VOTE_FOR_REVISION = 'revision';

    public const COST_OF_VOTE_FROM_COMMISSIONER = 1;
    public const COST_OF_VOTE_FROM_PRESIDING_COMMISSIONER = 1.1;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "user_uuid",
        "hotel_categorization_voting_uuid",
        "vote",
        "date_of_voting",
        "cost_of_vote",
        "created_at",
        "updated_at",
    ];

    protected $hidden = [
        "created_at",
        "updated_at",
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'role_uuid', 'user_uuid');
    }
}
