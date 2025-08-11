<?php

namespace App\Modules\Admin\Jarboe\Fields\Customized;

use App\Modules\Admin\Jarboe\Fields\Select;

final class FieldForRelationWithModelTheSTD extends Select
{
    public function isCurrentOption($option, $model = null, $relationIndex = 0): bool
    {
        if ($model) {
            $currentRelations = $model->{$this->getRelationMethod($relationIndex)}()->pluck($this->name());

            foreach ($currentRelations as $currentRelation) {
                if ($currentRelation === $option) {
                    return true;
                }
            }
        }

        return false;
    }

    public function syncRelations($model, $filedForRelationWithInernalModel)
    {
        $model->{$this->getRelationMethod()}()->delete();

        if($filedForRelationWithInernalModel) {
            $model->{$this->getRelationMethod()}()->create([
                $this->name() => $filedForRelationWithInernalModel
            ]);
        }
    }
}
