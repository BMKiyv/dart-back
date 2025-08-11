<?php

namespace App\Modules\Core\Elasticsearch;

use Elasticsearch\Client;
use Elasticsearch\ClientBuilder;

final class ElasticsearchClient extends Client
{
    public static function build(): Client
    {
        return ClientBuilder::create()
            ->setHosts(config('services.search.hosts'))
            ->build();
    }
}
