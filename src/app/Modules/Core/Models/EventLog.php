<?php

namespace App\Modules\Core\Models;

use App\Modules\Authorization\Models\User;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\core\Presenter\EventLogPresenter;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class EventLog extends BaseModel implements SearchingByLikeInTable
{
    use UsesUuid;
    use SearchingByLike;

    protected $primaryKey = 'uuid';

    protected string $presenter = EventLogPresenter::class;

    protected $table = 'logs_users_actions';

    public $timestamps = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_uuid',
        'username', //костыль
        'action',
        'ip',
        'description',
        'date_time',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_uuid');
    }
}
