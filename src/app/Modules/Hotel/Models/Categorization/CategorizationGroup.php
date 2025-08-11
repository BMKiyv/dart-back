<?php

namespace App\Modules\Hotel\Models\Categorization;

use App\Modules\Core\Models\BaseModel;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class CategorizationGroup extends BaseModel
{
    use UsesUuid;
    use SoftDeletes;
    use HasTranslations;
    use ShowForCreatedApplication;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_criterias_groups';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "title",
        "order_position",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public array $translatable = [
        'title',
    ];

    public function subgroups(): HasMany
    {
        return $this->hasMany(CategorizationSubgroup::class, 'group_uuid');
    }
}
