<?php

namespace App\Modules\Core\LoggerOfRequest\Drivers;

use Illuminate\Support\Str;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Jobs\LoggingActionInDBJob;
use App\Modules\Authorization\Models\RoleOfUser;
use Illuminate\Support\Facades\DB as DatabaseManager;

final class DB extends Driver
{
    public function write(): void
    {
        LoggingActionInDBJob::dispatchSync($this->logDTO);
    }

    public function finalWrite(): void
    {
        DatabaseManager::table('logs_users_actions')->insert(
            [
                'uuid' => (string) Str::uuid(),
                'user_uuid' => $this->logDTO->userUUID,
                'username' => $this->getUserName(User::find($this->logDTO->userUUID)->getRelationValue('role')),
                'action' => $this->logDTO->action,
                'date_time' => $this->logDTO->dateTime,
                'ip' => $this->logDTO->requestIP,
            ],
        );
    }

    //костыль
    private function getUserName(RoleOfUser $user): string
    {
        if(isset($user->full_name)) {
            $username = $user->full_name;
        } elseif (isset($user->head_full_name)) {
            $username = $user->head_full_name;
        } else {
            $username = 'Невідомий';
        }

        return $username;
    }
}
