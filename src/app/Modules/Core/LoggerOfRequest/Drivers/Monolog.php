<?php

namespace App\Modules\Core\LoggerOfRequest\Drivers;

use Illuminate\Support\Facades\Log;

final class Monolog extends Driver {

    public function write(): void
    {
        Log::channel('requests')->info($this->logDTO->action, [
            'request' => [
                'uri' => $this->logDTO->requestURI,
                'params' => $this->logDTO->requestParams,
                'client-ip' => $this->logDTO->requestIP,
                'status' => $this->logDTO->responseStatus,
            ],
            'response' => $this->logDTO->responseBody,
            'user' => [
                'uuid' => $this->logDTO->userUUID,
            ],
        ]);
    }
}
