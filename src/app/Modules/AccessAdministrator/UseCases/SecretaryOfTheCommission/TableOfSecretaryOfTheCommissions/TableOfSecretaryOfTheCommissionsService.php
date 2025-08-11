<?php

namespace App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\TableOfSecretaryOfTheCommissions;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\AccessAdministrator\UseCases\SecretaryOfTheCommission\TableOfSecretaryOfTheCommissions\Handlers\BuildTable;

final class TableOfSecretaryOfTheCommissionsService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
