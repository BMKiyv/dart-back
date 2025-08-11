<?php

namespace App\Modules\Hotel\Elasticsearch;

use App\Modules\Core\Elasticsearch\HandlersOfIndex\ElasticsearchIndexConfigurator;

final class HotelElasticsearchIndexConfigurator extends ElasticsearchIndexConfigurator
{
    /**
     * @inheritdoc
     */
    protected string $nameOfIndex = 'hotel';

    protected array $settings = [];
}
