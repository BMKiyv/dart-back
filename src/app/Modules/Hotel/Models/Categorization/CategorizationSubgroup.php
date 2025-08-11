<?php

namespace App\Modules\Hotel\Models\Categorization;

use App\Modules\Core\Models\BaseModel;
use Spatie\Translatable\HasTranslations;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class CategorizationSubgroup extends BaseModel
{
    use UsesUuid;
    use SoftDeletes;
    use HasTranslations;
    use ShowForCreatedApplication;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_criterias_subgroups';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "title",
        "group_uuid",
        "level",
        "order_position",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
      'level' => 'bool',
    ];

    public array $translatable = [
        'title',
    ];

    public function criterias(): HasMany
    {
        return $this->hasMany(CategorizationCriterion::class, 'subgroup_uuid');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(CategorizationGroup::class);
    }
}
