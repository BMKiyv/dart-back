<?php

namespace App\Modules\Hotel\Models\Categorization\CreatedForm;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;

final class History extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_application_history';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "user_uuid",
        "categorization_application_uuid",
        "old_status",
        "new_status",
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function applicationCriterion(): HasOne
    {
        return $this->hasOne(CategorizationCriterion::class, 'categorization_application_uuid');
    }
}
