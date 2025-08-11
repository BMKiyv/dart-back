<?php

namespace App\Modules\Registry\UseCases\Registry\Handlers;

use App\Modules\Core\Models\STD;
use App\Modules\Hotel\Models\Hotel;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\TourOperator;

abstract class BaseHandler implements CaseHandler
{
    protected STD $STD;

    public function getStatePresent(): ?string
    {
        if ($this->STD->state) {
            return $this->STD->state->public_name ?? null;
        }

        return null;
    }

    public function getSettlementPresent(): ?string
    {
        if ($this->STD->settlement) {
            return $this->STD->settlement->public_name ?? null;
        }

        return null;
    }

    public function getNamePresent(): ?string
    {
        if($this->STD instanceof Hotel) {
            $columnName = 'title';
        } elseif ($this->STD instanceof TourOperator) {
            $columnName = 'name_of_insurance';
        } else {
            throw new \RuntimeException('Type is invalid!');
        }

        return $this->STD->{$columnName};
    }

    public function getCodeEdrpouPresent(): ?string
    {
        return $this->STD->getAttribute('code_main');
    }
}
