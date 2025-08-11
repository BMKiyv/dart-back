<?php

namespace App\Modules\Core\UseCases\Table\Filters\BuildSelect\Methods;

use App\Modules\Core\Models\BaseModel;

final class FieldByRelation implements SelectFilter
{
    protected string $field;
    protected BaseModel $model;
    protected array $valuesForSelect;
    protected array $namesForSelect;
    public array $availableRelationship;

    public function __construct(
        BaseModel $model,
        string $field,
        array $availableRelationship
    )
    {
        $this->field = $field;
        $this->model = $model;
        $this->availableRelationship = $availableRelationship;

        $this->getValueForSelect();
        $this->getNamesForSelect();
    }

    /**
     * This function prepare names of variants for filter select.
     */
    public function getNamesForSelect(): void
    {
        $builder = (New $this->availableRelationship[$this->field]['model']);
        $builder = $builder->whereIn('uuid', $this->valuesForSelect);
        $builder = $builder->pluck($this->availableRelationship[$this->field]['column_name']);

        $this->namesForSelect = $builder->all();
    }

    /**
     * This function prepare values of variants for filter select.
     */
    public function getValueForSelect(): void
    {
        $column = $this->availableRelationship[$this->field]['local_key'];

        $this->valuesForSelect = $this->model::query()
            ->whereNotNull($column)
            ->groupBy($column)
            ->pluck($column)
            ->all();
    }

    /**
     * {@inheritDoc}
     *
     * @return array
     */
    public function getPrepareData(): array
    {
       $result = [];

       foreach ($this->valuesForSelect as $key => $value) {
           $result[] = [
               'name' => $this->namesForSelect[$key],
               'value' => $value,
           ];
       }

       return $result;
    }
}
