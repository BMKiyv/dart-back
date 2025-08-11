<?php

namespace App\Modules\ContentAdministrator\UseCases\ResearchFile\HandlingResearchFile\Handlers;

use App\Modules\ContentAdministrator\DTO\ResearchFiles\UpdateResearchFileDTO;
use App\Modules\ContentAdministrator\Models\ResearchFile;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Support\Facades\DB;

final class Update implements CaseHandler
{
    private ResearchFile $researchFile;
    private UpdateResearchFileDTO $updateResearchFileDTO;

    public function __construct(UpdateResearchFileDTO $updateResearchFileDTO)
    {
        $this->updateResearchFileDTO = $updateResearchFileDTO;
    }

    public function handle(): ResearchFile
    {
        DB::transaction(function () {
            $this->researchFile = ResearchFile::find($this->updateResearchFileDTO->uuid);

            $this->researchFile->update($this->updateResearchFileDTO->toArray());

            if(isset($this->updateResearchFileDTO->attachment)) {
                $this->researchFile->media()->first()->delete();
                $this->researchFile->addMedia($this->updateResearchFileDTO->attachment)->toMediaCollection(ResearchFile::$nameOfMediaCollectionForResearchFile);
            }
        });

        return $this->researchFile;
    }
}
