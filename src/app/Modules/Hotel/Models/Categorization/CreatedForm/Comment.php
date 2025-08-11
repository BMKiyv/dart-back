<?php

namespace App\Modules\Hotel\Models\Categorization\CreatedForm;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;

final class Comment extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_application_comments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "user_uuid",
        "categorization_application_uuid",
        "criterion_uuid",
        "message",
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'role_uuid', 'user_uuid');
    }

    public function criterion(): HasOne
    {
        return $this->hasOne(CriterionValue::class, 'criterion_uuid');
    }

    public function applicationCriterion(): BelongsTo
    {
        return $this->belongsTo(CategorizationCriterion::class, 'categorization_application_uuid', 'uuid');
    }
}
