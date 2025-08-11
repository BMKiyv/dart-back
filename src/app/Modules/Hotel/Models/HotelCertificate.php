<?php

namespace App\Modules\Hotel\Models;

use Spatie\MediaLibrary\HasMedia;
use App\Modules\Core\Models\BaseModel;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Modules\Core\Traits\Eloquent\UsesUuid;

final class HotelCertificate extends BaseModel implements HasMedia
{
    use UsesUuid;
    use InteractsWithMedia;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'hotel_certificates';

    public const NOTE_THE_VALID_CERTIFICATE = 'valid_certificate';
    public const NOTE_THE_SUSPEND_CERTIFICATE = 'suspended_certificate';
    public const NOTE_THE_REVOKED_CERTIFICATE = 'revoked_certificate';

    public static string $nameOfMediaCollectionForCertificate = 'hotel_certificate_main';
    public static string $nameOfMediaCollectionForAttachmentOfGroundsForGranting = 'hotel_certificate_attachment_of_grounds_for_granting';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "title",
        "hotel_uuid",
        "categorization_application_uuid",
        "certificate_series",
        "certificate_number",
        "certificate_validity",
        "certificate_term_start",
        "certificate_term_end",
        "notes",
        "service_type",
        "grounds_for_granting",
        "registered_number",
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'hotel_uuid',
    ];

    protected $casts = [
        'certificate_term_start' => 'date',
        'certificate_term_end' => 'date',
    ];
}
