<?php

namespace App\Modules\Registry\UseCases\Registry;

use App\Modules\Core\Models\STD;
use App\Modules\Registry\DTO\AddSTDInRegistryDTO;
use App\Modules\Registry\UseCases\Registry\Handlers\AddSTD;
use App\Modules\Registry\UseCases\Registry\Handlers\UpdateSTD;

final class RegistryService
{
    public function addSTD(AddSTDInRegistryDTO $registryDTO): void
    {
        (new AddSTD($registryDTO))->handle();
    }

    public function updateSTD(STD $STD): void
    {
        (new UpdateSTD($STD))->handle();
    }
}
