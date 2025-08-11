<?php

namespace App\Modules\Registry\UseCases\Registry\Handlers;

use Illuminate\Support\Facades\DB;
use App\Modules\Registry\Models\Registry;
use App\Modules\Registry\DTO\AddSTDInRegistryDTO;

final class AddSTD extends BaseHandler
{
    private AddSTDInRegistryDTO $registryDTO;

    public function __construct(AddSTDInRegistryDTO $registryDTO)
    {
        $this->registryDTO = $registryDTO;
    }

    public function handle(): void
    {
        DB::transaction(function () {
            /** @var Registry $registry */
            $registry = Registry::create([
                'uuid' => $this->registryDTO->uuid,
                'type' => $this->registryDTO->type,
            ]);

            $this->STD = $registry->getRelationValue('STD');

            $registry->update([
                'name' => $this->getNamePresent(),
                'state' => $this->getStatePresent(),
                'settlement' => $this->getSettlementPresent(),
                'code_edrpou' => $this->getCodeEdrpouPresent(),
            ]);
        });
    }
}
