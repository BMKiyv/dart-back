<?php

namespace App\Modules\Hotel\Models\Categorization;

use App\Modules\Core\Models\BaseModel;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

final class CategorizationCriterion extends BaseModel implements ICategorizationCriterionType
{
    use UsesUuid;
    use SoftDeletes;
    use HasTranslations;
    use ShowForCreatedApplication;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_criterias';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "subgroup_uuid",
        "title",
        "mask",
        "type",
        "order_position",
        "classnames",
        "validation",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'validation' => 'json',
    ];

    public array $translatable = [
        'title',
    ];

    public function subgroup(): BelongsTo
    {
        return $this->belongsTo(CategorizationSubgroup::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(OptionForSelect::class, 'categorization_criterion_uuid');
    }

    public function relations(): HasMany
    {
        return $this->hasMany(CategorizationCriterionRelation::class, 'parent_criterion_uuid');
    }

    public function relatedCriteria(): HasManyThrough
    {
        return $this->hasManyThrough(
            __CLASS__,
            CategorizationCriterionRelation::class,
            'parent_criterion_uuid',
            'uuid',
            'uuid',
            'child_criterion_uuid',
            'relations'
        );
    }

    public function relationWithModelTheHotel(): HasOne
    {
        return $this->hasOne(CategorizationRelationWithInternalModel::class, 'criteria_uuid');
    }
}
