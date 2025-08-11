<?php

namespace App\Modules\Authorization\Presenters;

use Yaro\Presenter\AbstractPresenter;

final class UserPresenter extends AbstractPresenter
{
    protected $arrayable = [
        'uuid',
        'email',
        'role',
        'is_activate_authorization_by_ecp',
        'is_has_ecp',
        'is_active',
        'created_at',
        'updated_at',
    ];

    public function getUuidPresent(): string
    {
        return $this->model->role_uuid;
    }

    public function getRolePresent(): array
    {
        $role = $this->model->getRelationValue('role')->toArray();

        $role['type'] = $this->model->role;

        unset($role['uuid']);

        return $role;
    }
}
