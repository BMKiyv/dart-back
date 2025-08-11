<?php

namespace App\Modules\ContentAdministrator\UseCases\Presentation\HandlingPresentation;

use App\Modules\ContentAdministrator\Models\Presentation;
use App\Modules\ContentAdministrator\DTO\Presentations\UpdatePresentationDTO;
use App\Modules\ContentAdministrator\DTO\Presentations\CreatePresentationDTO;
use App\Modules\ContentAdministrator\UseCases\Presentation\HandlingPresentation\Handlers\Get;
use App\Modules\ContentAdministrator\UseCases\Presentation\HandlingPresentation\Handlers\Delete;
use App\Modules\ContentAdministrator\UseCases\Presentation\HandlingPresentation\Handlers\Create;
use App\Modules\ContentAdministrator\UseCases\Presentation\HandlingPresentation\Handlers\Update;

final class PresentationService
{
    public function get(string $uuid): Presentation
    {
        return (new Get($uuid))->handle();
    }

    public function delete(string $uuid): bool
    {
        return (new Delete($uuid))->handle();
    }

    public function create(CreatePresentationDTO $createPresentationDTO): Presentation
    {
        return (new Create($createPresentationDTO))->handle();
    }

    public function update(UpdatePresentationDTO $updatePresentationDTO): Presentation
    {
        return (new Update($updatePresentationDTO))->handle();
    }
}
