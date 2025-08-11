<?php

namespace App\Modules\Core\Jobs;

use App\Modules\Core\LoggerOfRequest\LogDTO;
use App\Modules\Core\LoggerOfRequest\Drivers\DB as LoggingInDB;

final class LoggingActionInDBJob extends BaseJob
{
    protected LogDTO $logDTO;

    public function __construct(LogDTO $logDTO)
    {
        $this->logDTO = $logDTO;
    }

    public function handle(): void
    {
        (new LoggingInDB($this->logDTO))->finalWrite();
    }
}
