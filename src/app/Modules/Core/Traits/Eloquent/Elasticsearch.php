<?php

namespace App\Modules\Core\Traits\Eloquent;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Modules\Core\Elasticsearch\ElasticsearchObserver;
use App\Modules\Core\Elasticsearch\HandlersOfIndex\SearchByElastic;

/**
 * @property array $fieldsForSavagingInElasticSearch
 * @property array $fieldsForSearchingByElasticSearch
 */
trait Elasticsearch
{
//    public function bootElasticsearch(): void
//    {
//        static::observe(ElasticsearchObserver::class);
//    }

    public function getSearchIndex(): string
    {
        $prefix = config('database.elasticsearch.prefix') ?? Str::snake(env('APP_NAME'));
        $name = $this->elasticSearchIndex ?? $this->getTable();

        return "{$prefix}_{$name}";
    }

    public function getSearchType(): string
    {
        return  '_doc';
    }

    public function saveInElastic(): array
    {
        return Arr::only($this->toArray(), $this->getFieldsForSavagingInElasticSearch());
    }

    public function getFieldsForSavagingInElasticSearch(): array
    {
        return $this->fieldsForSavagingInElasticSearch;
    }

    public function getFieldsForSearchingByElasticSearch(): array
    {
        return $this->fieldsForSearchingByElasticSearch ?? $this->getFieldsForSavagingInElasticSearch();
    }

    public function searchByElastic(string $query): array
    {
        return (new SearchByElastic($this, $query))->getAsItems()->handle();
    }

    public function searchByElasticGetIDS(string $query): array
    {
        return (new SearchByElastic($this, $query))->getAsIDS()->handle();
    }
}
