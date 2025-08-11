<?php

namespace App\Modules\AccessAdministrator\UseCases\CertificationAgency\TableOfCertificationAgencies;

use App\Modules\Core\UseCases\Table\TableService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Modules\AccessAdministrator\UseCases\CertificationAgency\TableOfCertificationAgencies\Handlers\BuildTable;

final class TableOfCertificationAgenciesService implements TableService
{
    public function build(): LengthAwarePaginator
    {
        return (new BuildTable)->handle();
    }
}
