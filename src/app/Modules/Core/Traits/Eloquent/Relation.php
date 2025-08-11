<?php

namespace App\Modules\Core\Traits\Eloquent;

use App\Modules\Core\Models\Relations\HasManySyncable;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

trait Relation
{
    /**
     * Overrides the default Eloquent hasMany relationship to return a HasManySyncable.
     *
     * {@inheritDoc}
     */
    public function hasMany($related, $foreignKey = null, $localKey = null): HasManySyncable
    {
        $instance = $this->newRelatedInstance($related);

        $foreignKey = $foreignKey ?: $this->getForeignKey();

        $localKey = $localKey ?: $this->getKeyName();

        return new HasManySyncable(
            $instance->newQuery(), $this, $instance->getTable().'.'.$foreignKey, $localKey
        );
    }

    public function hasManyThrough($related, $through, $firstKey = null, $secondKey = null, $localKey = null, $secondLocalKey = null, $additionalRelation = null): HasManyThrough
    {
        $relation = parent::hasManyThrough($related, $through, $firstKey, $secondKey, $localKey, $secondLocalKey);

        if($additionalRelation) {
            $relation->additionalRelation = $additionalRelation;
        }

        return $relation;
    }
}
