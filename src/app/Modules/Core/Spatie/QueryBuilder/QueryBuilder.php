<?php

namespace App\Modules\Core\Spatie\QueryBuilder;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Pagination\Paginator;
use App\Modules\Core\Models\BaseModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Spatie\QueryBuilder\QueryBuilder as BaseQueryBuilder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;

final class QueryBuilder extends BaseQueryBuilder
{
    /**
     * @param EloquentBuilder|Relation|string $subject
     * @param Request|null $request
     *
     * @return QueryBuilder
     */
    public static function for($subject, ?Request $request = null): self
    {
        if (is_subclass_of($subject, BaseModel::class)) {
            $subject = $subject->newQuery();
        }

        return new static($subject, $request);
    }

    public function __call($name, $arguments)
    {
        $result = $this->forwardCallTo($this->subject, $name, $arguments);

        /*
         * If the forwarded method call is part of a chain we can return $this
         * instead of the actual $result to keep the chain going.
         */
        if ($result === $this->subject) {
            return $this;
        }

        if($result instanceof Collection and $name === 'pluck') {
            return $result;
        }

        if ($result instanceof Model) {
            $this->addAppendsToResults(collect([$result]));
        }

        if ($result instanceof Collection) {
            $this->addAppendsToResults($result);
        }

        if ($result instanceof LengthAwarePaginator || $result instanceof Paginator || $result instanceof CursorPaginator) {
            $this->addAppendsToResults(collect($result->items()));
        }

        return $result;
    }
}
