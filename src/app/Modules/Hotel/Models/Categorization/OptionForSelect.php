<?php

namespace App\Modules\Hotel\Models\Categorization;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class OptionForSelect extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_criterion_select_options';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "title",
        "categorization_criterion_uuid",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'categorization_criterion_uuid',
    ];

    public function criterion(): HasOne
    {
        return $this->hasOne(CategorizationCriterion::class, 'uuid', 'categorization_criterion_uuid');
    }
}
