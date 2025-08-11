<?php

namespace App\Modules\WebSite\Models;

use Spatie\MediaLibrary\HasMedia;
use App\Modules\Core\Models\BaseModel;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\Core\Models\SearchingByLikeInTable;
use App\Modules\Core\Traits\Eloquent\SearchingByLike;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\WebSite\Presenters\News\NewsPresenter;
use App\Modules\ContentAdministrator\Models\ContentAdministrator;

final class News extends BaseModel implements HasMedia, SearchingByLikeInTable
{
    use UsesUuid;
    use SearchingByLike;
    use InteractsWithMedia;

    protected $primaryKey = 'uuid';

    protected string $presenter = NewsPresenter::class;

    protected $table = 'news';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uuid',
        'name',
        'tags',
        'author_uuid',
        'main',
        'text',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'tags' => 'array',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(ContentAdministrator::class, 'author_uuid', 'uuid');
    }
}
