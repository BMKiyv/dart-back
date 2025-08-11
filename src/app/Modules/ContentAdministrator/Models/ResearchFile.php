<?php

namespace App\Modules\ContentAdministrator\Models;

use Spatie\MediaLibrary\HasMedia;
use App\Modules\Core\Models\BaseModel;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\Core\Models\SearchingByLikeInTable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;
use App\Modules\WebSite\Presenters\ResearchFile\ResearchFilePresenter;

final class ResearchFile extends BaseModel implements SearchingByLikeInTable, HasMedia
{
    use UsesUuid;
    use SearchingByLike;
    use InteractsWithMedia;

    protected $primaryKey = 'uuid';

    public string $presenter = ResearchFilePresenter::class;

    protected $table = 'research_files';

    public static string $nameOfMediaCollectionForResearchFile = 'research_files';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "author_uuid",
        "title",
        "type",
        "created_at",
        "updated_at",
    ];

    protected $hidden = [
        "created_at",
        "updated_at",
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(ContentAdministrator::class, 'author_uuid', 'uuid');
    }
}
