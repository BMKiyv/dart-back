<?php

namespace App\Modules\Core\Elasticsearch\HandlersOfIndex;

use Elasticsearch\Client;
use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Model;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\Elasticsearch\ElasticsearchModel;
use App\Modules\Core\Elasticsearch\ElasticsearchClient;

final class SearchByElastic implements CaseHandler
{
    private Model $model;
    private string $query;
    private Client $client;

    private bool $getAsItems;

    public function __construct(ElasticsearchModel $model, string $query)
    {
        $this->model = $model;
        $this->query = $query;
        $this->client = ElasticsearchClient::build();
    }

    public function getAsItems(): SearchByElastic
    {
        $this->getAsItems = true;

        return $this;
    }

    public function getAsIDS(): SearchByElastic
    {
        $this->getAsItems = false;

        return $this;
    }

    public function handle(): array
    {
        return $this->buildResult($this->searchByElasticSearch());
    }

    private function buildResult(array $responseFromElasticSearch): array
    {
        if ($this->getAsItems) {
            $result = $this->getItems($responseFromElasticSearch);
        } else {
            $result = $this->getIDS($responseFromElasticSearch);
        }

        return $result;
    }

    private function getIDS(array $responseFromElasticSearch): array
    {
        return Arr::pluck($responseFromElasticSearch['hits']['hits'], ['_id']);
    }

    private function getItems(array $responseFromElasticSearch): array
    {
        $arrayableAttributes = $this->model->getFieldsForSavagingInElasticSearch();

        $results['items'] = [];
        foreach ($responseFromElasticSearch['hits']['hits'] as $item) {
            $item = $item['_source'];

            $results['items'][] = Arr::only($item, $arrayableAttributes);
        }

        $results['total'] = $responseFromElasticSearch['hits']['total']['value'];

        return $results;
    }

    private function searchByElasticSearch(): array
    {
        return $this->client->search([
            'index' => $this->model->getSearchIndex(),
//            'type' => $this->model->getSearchType(),
            'body' => [
                'size' => 100,
                'query' => [
                    'multi_match' => [
                        'query'   => $this->query,
                        'fields'  => $this->model->getFieldsForSearchingByElasticSearch(),
                        'type'    => 'phrase_prefix',
                    ],
                ],
            ],
        ]);
    }
}
