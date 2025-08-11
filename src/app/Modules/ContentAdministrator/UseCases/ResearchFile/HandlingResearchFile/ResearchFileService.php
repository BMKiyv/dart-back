<?php

namespace App\Modules\ContentAdministrator\UseCases\ResearchFile\HandlingResearchFile;

use App\Modules\ContentAdministrator\Models\ResearchFile;
use App\Modules\ContentAdministrator\DTO\ResearchFiles\UpdateResearchFileDTO;
use App\Modules\ContentAdministrator\DTO\ResearchFiles\CreateResearchFileDTO;
use App\Modules\ContentAdministrator\UseCases\ResearchFile\HandlingResearchFile\Handlers\Get;
use App\Modules\ContentAdministrator\UseCases\ResearchFile\HandlingResearchFile\Handlers\Delete;
use App\Modules\ContentAdministrator\UseCases\ResearchFile\HandlingResearchFile\Handlers\Create;
use App\Modules\ContentAdministrator\UseCases\ResearchFile\HandlingResearchFile\Handlers\Update;

final class ResearchFileService
{
    public function get(string $uuid): ResearchFile
    {
        return (new Get($uuid))->handle();
    }

    public function delete(string $uuid): bool
    {
        return (new Delete($uuid))->handle();
    }

    public function create(CreateResearchFileDTO $createResearchFileDTO): ResearchFile
    {
        return (new Create($createResearchFileDTO))->handle();
    }

    public function update(UpdateResearchFileDTO $updateResearchFileDTO): ResearchFile
    {
        return (new Update($updateResearchFileDTO))->handle();
    }
}
