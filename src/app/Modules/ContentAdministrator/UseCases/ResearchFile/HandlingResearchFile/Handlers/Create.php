<?php

namespace App\Modules\ContentAdministrator\UseCases\ResearchFile\HandlingResearchFile\Handlers;

use App\Modules\ContentAdministrator\DTO\ResearchFiles\CreateResearchFileDTO;
use App\Modules\ContentAdministrator\Models\ResearchFile;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final class Create implements CaseHandler
{
    private ResearchFile $researchFile;
    private CreateResearchFileDTO $createResearchFileDTO;

    public function __construct(CreateResearchFileDTO $createResearchFileDTO)
    {
        $this->createResearchFileDTO = $createResearchFileDTO;
    }

    public function handle(): ResearchFile
    {
        $this->createResearchFileDTO->author_uuid = Auth::id();

        DB::transaction(function () {
            $this->researchFile = ResearchFile::create($this->createResearchFileDTO->toArray());

            $this->researchFile->addMedia($this->createResearchFileDTO->attachment)->toMediaCollection(ResearchFile::$nameOfMediaCollectionForResearchFile);
        });

        return $this->researchFile;
    }
}
