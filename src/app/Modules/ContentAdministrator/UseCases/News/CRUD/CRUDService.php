<?php

namespace App\Modules\ContentAdministrator\UseCases\News\CRUD;

use App\Modules\WebSite\Models\News;
use App\Modules\ContentAdministrator\DTO\News\CreateNewsDTO;
use App\Modules\ContentAdministrator\DTO\News\UpdateNewsDTO;
use App\Modules\ContentAdministrator\UseCases\News\CRUD\Handlers\Get;
use App\Modules\ContentAdministrator\UseCases\News\CRUD\Handlers\Create;
use App\Modules\ContentAdministrator\UseCases\News\CRUD\Handlers\Update;
use App\Modules\ContentAdministrator\UseCases\News\CRUD\Handlers\Delete;

final class CRUDService
{
    public function create(CreateNewsDTO $createNewsDTO): News
    {
        return (new Create($createNewsDTO))->handle();
    }

    public function update(UpdateNewsDTO $updateNewsDTO): News
    {
        return (new Update($updateNewsDTO))->handle();
    }

    public function delete(string $uuid): bool
    {
        return (new Delete($uuid))->handle();
    }

    public function get(string $uuid): News
    {
        return (new Get($uuid))->handle();
    }
}
