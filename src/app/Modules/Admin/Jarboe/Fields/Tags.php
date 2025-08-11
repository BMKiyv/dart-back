<?php

namespace App\Modules\Admin\Jarboe\Fields;

use Illuminate\Http\Request;
use Yaro\Jarboe\Table\Fields\Tags as BaseTags;

final class Tags extends BaseTags
{
    public function afterUpdate($model, Request $request)
    {
        if (!$this->isRelationField()) {
            return;
        }

        $data = $request->get($this->name(), []);

        $nameOfPrimaryKey = $model->{$this->getRelationMethod()}()->getRelated()->getKeyName();

        foreach ($data as $key => $tag) {
            $data[$key] = [
                $model->{$this->getRelationMethod()}()->getForeignKeyName() => $model->getKey(),
                $this->getRelationTitleField() => $tag,
            ];

            if($primaryKey = $model->{$this->getRelationMethod()}()->where('title', $tag)->value($nameOfPrimaryKey)) {
                $data[$key][$nameOfPrimaryKey] = $primaryKey;
            }
        }

        $model->{$this->getRelationMethod()}()->sync($data);
    }
}
