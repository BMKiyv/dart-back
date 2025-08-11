<?php

namespace App\Modules\Hotel\Models\Categorization\CreatedForm;

use App\Modules\CertificationAgency\Models\CertificationAgency;
use Spatie\MediaLibrary\HasMedia;
use App\Modules\Hotel\Models\Hotel;
use App\Modules\Core\Models\BaseModel;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Modules\Hotel\Models\HotelCertificate;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Modules\Core\Models\SearchingByLikeInTable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;

final class CategorizationApplication extends BaseModel implements ICategorizationApplicationStatus, SearchingByLikeInTable, HasMedia
{
    use UsesUuid;
    use SearchingByLike;
    use HasTranslations;
    use InteractsWithMedia;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_categorization_applications';

    public static string $nameOfMediaCollectionForPDF = 'hotel_application_categorization_pdf';
    public static string $nameOfMediaCollectionForArchive = 'hotel_application_categorization_archive';
    public static string $nameOfMediaCollectionForScheduleAttachment = 'hotel_application_categorization_schedule_attachment';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "number",
        "categorization_name",
        "user_uuid",
        "certification_agency_uuid",
        "filing_status",
        "review_status",
        "is_signed",
        "is_viewed",
        "applied_at",
        "voting_at",
        "submitted_at",
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public array $fieldsForSearchingAsBasic = [
        'number',
        'submitted_at',
    ];

    public array $translatable = [
        'categorization_name',
    ];

    public function criteria(): HasMany
    {
        return $this->hasMany(CriterionValue::class, 'categorization_application_uuid');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'categorization_application_uuid');
    }

    public function history(): HasOne
    {
        return $this->hasOne(History::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(HotelCertificate::class);
    }

    public function hotel(): HasOne
    {
        return $this->hasOne(Hotel::class, 'uuid', 'user_uuid');
    }

    public function certificationAgency(): HasOne
    {
        return $this->hasOne(CertificationAgency::class, 'uuid', 'certification_agency_uuid');
    }
}
