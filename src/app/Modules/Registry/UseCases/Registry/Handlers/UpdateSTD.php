<?php

namespace App\Modules\Registry\UseCases\Registry\Handlers;

use App\Modules\Core\Models\STD;
use App\Modules\Registry\Models\Registry;

final class UpdateSTD extends BaseHandler
{
    public function __construct(STD $STD)
    {
        $this->STD = $STD;
    }

    public function handle(): void
    {
        $this->STD->refresh();

        $registry = Registry::find($this->STD->getAttribute('uuid'));

        if($registry) {
            $registry->update([
                'name' => $this->getNamePresent(),
                'state' => $this->getStatePresent(),
                'settlement' => $this->getSettlementPresent(),
                'code_edrpou' => $this->getCodeEdrpouPresent(),
            ]);
        }
    }
}
