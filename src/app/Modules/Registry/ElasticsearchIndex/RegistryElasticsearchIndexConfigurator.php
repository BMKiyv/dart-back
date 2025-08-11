<?php

namespace App\Modules\Registry\ElasticsearchIndex;

use App\Modules\Core\Elasticsearch\HandlersOfIndex\ElasticsearchIndexConfigurator;

final class RegistryElasticsearchIndexConfigurator extends ElasticsearchIndexConfigurator
{
    /**
     * @inheritdoc
     */
    protected string $nameOfIndex = 'registry';

    protected array $settings = [];
}
