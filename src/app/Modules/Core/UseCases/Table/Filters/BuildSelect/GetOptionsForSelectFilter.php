<?php

namespace App\Modules\Core\UseCases\Table\Filters\BuildSelect;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\UseCases\Table\Filters\BuildSelect\Methods\FieldInTable;
use App\Modules\Core\UseCases\Table\Filters\BuildSelect\Methods\FieldByRelation;

abstract class GetOptionsForSelectFilter implements CaseHandler
{
    protected string $field;
    protected BaseModel $model;
    protected array $availableRelationship = [];

    public function __construct(BaseModel $model, string $field) {
        $this->field = $field;
        $this->model = $model;
    }

    public function handle(): array
    {
        if($this->getFieldThroughRelation()) {
            $select_filter = (New FieldByRelation($this->model, $this->field, $this->availableRelationship));
        } else {
            $select_filter = New FieldInTable($this->model, $this->field);
        }

        return $select_filter->getPrepareData();
    }

    protected function getFieldThroughRelation(): bool
    {
        return isset($this->availableRelationship[$this->field]);
    }
}
