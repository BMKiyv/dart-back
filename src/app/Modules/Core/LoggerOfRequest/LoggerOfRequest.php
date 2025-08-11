<?php

namespace App\Modules\Core\LoggerOfRequest;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Modules\Core\LoggerOfRequest\Drivers\DB;
use App\Modules\Core\LoggerOfRequest\Drivers\Driver;
use App\Modules\Core\LoggerOfRequest\Drivers\Monolog;

final class LoggerOfRequest
{
    private Request $request;
    private JsonResponse $response;

    private array $drivers = [
        Monolog::class,
        DB::class,
    ];

    public function __construct(Request $request, JsonResponse $response)
    {
        $this->request = $request;
        $this->response = $response;
    }

    public function write(): void
    {
        $log = (new LogDTOFactory($this->request, $this->response))->handle();

        /* @var Driver $driver */
        foreach ($this->drivers as $driver) {
            (new $driver($log))->write();
        }
    }
}
