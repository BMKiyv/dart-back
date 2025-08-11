<?php

namespace App\Modules\Hotel\Models\Categorization;

use App\Modules\Core\Models\BaseModel;
use Spatie\Translatable\HasTranslations;
use App\Modules\Core\Traits\Eloquent\UsesUuid;

final class ApplicationSetting extends BaseModel
{
    use UsesUuid;
    use HasTranslations;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_application_settings';

    protected array $availablePeriods = [
        'week',
        'month',
        'quarter',
        'year',
    ];

    public array $translatable = [
        'name_of_application',
    ];
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "period",
        "name_of_application",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
