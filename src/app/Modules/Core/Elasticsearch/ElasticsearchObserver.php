<?php

namespace App\Modules\Core\Elasticsearch;

use Elasticsearch\Client;
use Illuminate\Database\Eloquent\Model;

final class ElasticsearchObserver
{
    private Client $client;

    public function __construct()
    {
        $this->client = ElasticsearchClient::build();
    }

    public function saved(Model $model): void
    {
        $this->client->index([
            'index' => $model->getSearchIndex(),
            'type' => $model->getSearchType(),
            'id' => $model->getKey(),
            'body' => $model->saveInElastic(),
        ]);
    }

    public function deleted(Model $model): void
    {
        $this->client->delete([
            'index' => $model->getSearchIndex(),
            'type' => $model->getSearchType(),
            'id' => $model->getKey(),
        ]);
    }
}
