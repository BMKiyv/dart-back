<?php

namespace App\Modules\Core\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class BaseController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public string $actionForLogging;

    public function response(
        string $message = 'Success!',
        array $data = [],
        array $error = [],
        int $status = 200
    ): JsonResponse
    {
        $response = response()->api($message, $data, $error, $status);

        $this->actionForLogging = $this->actionForLogging ?? Str::snake($message);
        $response->header('Action-Log', $this->actionForLogging);

        return $response;
    }

    public function convertArrayKeysToCamelCase(array $data): array
    {
        foreach ($data as $key => $item) {
            $preparedKey = Str::camel($key);
            if($preparedKey !== $key) {
                $data[Str::camel($key)] = $item;

                unset($data[$key]);
            }
        }

        return $data;
    }
}
