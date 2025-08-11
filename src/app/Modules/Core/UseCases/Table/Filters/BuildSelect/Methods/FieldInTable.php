<?php

namespace App\Modules\Core\UseCases\Table\Filters\BuildSelect\Methods;

use App\Modules\Core\Models\BaseModel;

final class FieldInTable implements SelectFilter
{
    protected BaseModel $model;
    protected string $field;

    public function __construct(
        BaseModel $model,
        string $field
    )
    {
        $this->model = $model;
        $this->field = $field;
    }

    /**
     * {@inheritDoc}
     *
     * @return array
     */
    public function getPrepareData(): array
    {
        $builder = $this->model::disablePresenter();
        $builder = $builder->where($this->field, '!=', null);
        $builder = $builder->select("$this->field as value", "$this->field as name");
        $builder = $builder->groupBy('value');

        return $builder->get()->toArray();
    }
}
