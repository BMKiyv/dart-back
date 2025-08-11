<?php

namespace App\Modules\Hotel\Models\Categorization;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;

final class CategorizationCriterionRelation extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_criterion_relations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "parent_criterion_uuid",
        "child_criterion_uuid",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
