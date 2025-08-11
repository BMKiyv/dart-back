<?php

namespace App\Modules\WebSite\UseCases\Registry\Additional\Handlers;

use App\Modules\Registry\Models\Registry;
use App\Modules\Core\UseCases\CaseHandler;

final class BasicSearch implements CaseHandler
{
    public string $query;
    public Registry $registry;

    public function __construct(string $query)
    {
        $this->query = $query;
        $this->registry = new Registry;
    }

    public function handle(): array
    {
       return $this->registry->searchByElastic($this->query);
    }
}
