<?php

namespace App\Modules\Hotel\Models\Categorization\CreatedForm;

use Spatie\MediaLibrary\HasMedia;
use App\Modules\Core\Models\BaseModel;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;

final class CriterionValue extends BaseModel implements HasMedia
{
    use UsesUuid;
    use InteractsWithMedia;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_criterias_values';

    public static string $nameOfMediaCollection = 'hotel_categorization_criterias_attachment';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "categorization_application_uuid",
        "categorization_criterion_uuid",
        "value",
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function optionsFromSelect(): HasMany
    {
        return $this->hasMany(SelectedOptionFromSelect::class, 'criterion_value_uuid');
    }

    public function applicationCriterion(): BelongsTo
    {
        return $this->belongsTo(CategorizationCriterion::class, 'categorization_criterion_uuid', 'uuid');
    }
}
