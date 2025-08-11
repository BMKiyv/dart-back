<?php

namespace App\Modules\Hotel\Models\Categorization;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;

final class CategorizationRelationWithInternalModel extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_criteria_relations_with_internal_model';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "criteria_uuid",
        "column_name_from_hotel_model",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
