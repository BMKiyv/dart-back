<?php

namespace App\Modules\TourOperator\Models\Report\CreatedForm;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Modules\TourOperator\Models\Report\OptionForSelect;

final class SelectedOptionFromSelect extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_report_criterias_selected_options';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "criterion_value_uuid",
        "criterion_select_option_uuid",
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function value(): HasOne
    {
        return $this->hasOne(OptionForSelect::class, 'uuid', 'criterion_select_option_uuid');
    }
}
