<?php

namespace App\Modules\Core\LoggerOfRequest\Drivers;

use App\Modules\Core\LoggerOfRequest\LogDTO;

abstract class Driver {

    protected LogDTO $logDTO;

    public function __construct(LogDTO $logDTO)
    {
        $this->logDTO = $logDTO;
    }

    abstract public function write(): void;
}
