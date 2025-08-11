<?php

namespace App\Modules\Core\UseCases\Trembita\Nais\Edr;

use App\Modules\Core\UseCases\Trembita\Nais\Edr\Objects\SubjectObject;

class EDRService
{
    public function getSubject(string $code): SubjectObject
    {
        return (new Handlers\SearchSubject($code))->handle();
    }
}