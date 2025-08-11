<?php

namespace App\Modules\Registry\Models;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\Core\Traits\Eloquent\Elasticsearch;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Modules\Core\Elasticsearch\ElasticsearchModel;
use App\Modules\Registry\Presenters\RegistryPresenter;

final class Registry extends BaseModel implements ElasticsearchModel
{
    use UsesUuid;
    use Elasticsearch;

    protected $primaryKey = 'uuid';

    protected string $presenter = RegistryPresenter::class;

    protected $table = 'registry';

    public const TYPE_STD_HOTEL = 'hotel';
    public const TYPE_STD_TOUR_OPERATOR = 'tour_operator';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'uuid',
        'type',
        'name',
        'state',
        'settlement',
        'code_edrpou',
        'created_at',
        'updated_at',
    ];

    private array $fieldsForSavagingInElasticSearch = [
        'name',
        'state',
        'settlement',
        'code_edrpou',
    ];

    public function STD(): MorphTo
    {
        return $this->morphTo('STD', 'type', 'uuid');
    }
}
