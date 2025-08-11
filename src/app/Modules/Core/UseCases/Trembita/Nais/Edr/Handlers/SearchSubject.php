<?php

namespace App\Modules\Core\UseCases\Trembita\Nais\Edr\Handlers;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Core\UseCases\Trembita\Nais\Edr\Objects\SubjectObject;
use Illuminate\Support\Arr;

class SearchSubject implements CaseHandler
{
    private string $code;

    public function __construct(string $code)
    {
        $this->code = $code;
    }

    public function handle(): SubjectObject
    {
        return $this->getDetail($this->getSubjectId());
    }

    protected function getSubjectId(): string
    {
        return Arr::get((new SearchSubjects($this->code))->handle(), '0.id');
    }

    protected function getDetail(string $id): SubjectObject
    {
        return (new SearchDetail($id))->handle();
    }
}