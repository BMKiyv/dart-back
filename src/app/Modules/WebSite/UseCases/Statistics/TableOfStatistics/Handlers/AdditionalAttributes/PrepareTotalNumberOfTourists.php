<?php

namespace App\Modules\WebSite\UseCases\Statistics\TableOfStatistics\Handlers\AdditionalAttributes;

class PrepareTotalNumberOfTourists extends BaseHandler
{
    public function handle(): int
    {
        return $this->builder->sum('number_of_tourists');
    }
}
