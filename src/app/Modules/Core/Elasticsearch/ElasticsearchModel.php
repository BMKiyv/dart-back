<?php

namespace App\Modules\Core\Elasticsearch;

interface ElasticsearchModel
{
    public function getSearchIndex();
    public function getSearchType();
    public function saveInElastic();
    public function getFieldsForSavagingInElasticSearch();
    public function getFieldsForSearchingByElasticSearch();
}
