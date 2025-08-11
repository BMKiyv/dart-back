<?php

namespace App\Modules\Core\LoggerOfRequest;

use App\Modules\Core\DTO\BaseDTO;
use Carbon\Carbon;

final class LogDTO extends BaseDTO
{
   public string $action;

   public string $requestURI;
   public string $requestIP;
   public array $requestParams;

   public string $responseBody;
   public int $responseStatus;

   public string $userUUID;

   public Carbon $dateTime;
}
