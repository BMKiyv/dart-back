<?php

namespace App\Modules\AccessAdministrator\UseCases\Dart\ActionsWithDart\Handlers;

use App\Modules\Dart\Models\Dart;
use App\Modules\Authorization\Models\User;
use App\Modules\AccessAdministrator\DTO\Users\Dart\UpdateDartDTO;
use App\Modules\AccessAdministrator\UseCases\BaseHandlers\BaseCreateUser;

final class UpdateDart extends BaseCreateUser
{
    private UpdateDartDTO $userDTO;

    public function __construct(UpdateDartDTO $userDTO)
    {
        $this->userDTO = $userDTO;
    }

    public function handle(): User
    {
        $dart = Dart::find($this->userDTO->uuid);
        $dart->update($this->userDTO->toArray());

        if (isset($this->userDTO->is_active)) {
            $dart->user->update(['is_active' => $this->userDTO->is_active]);
        }

        $dart->refresh();

        return $dart->user;
    }
}
