<?php

namespace App\Modules\Core\Elasticsearch\HandlersOfIndex;

use Illuminate\Support\Str;

abstract class ElasticsearchIndexConfigurator
{
    /**
     * The name of the index to be created.
     */
    protected string $nameOfIndex;

    public array $body = [];

    public function getName(): string
    {
        $name = $this->nameOfIndex ?? Str::snake(str_replace('ElasticsearchIndexConfigurator', '', class_basename($this)));
        $prefix = config('database.elasticsearch.prefix') ?? Str::snake(env('APP_NAME'));

        return "{$prefix}_{$name}";
    }
}
