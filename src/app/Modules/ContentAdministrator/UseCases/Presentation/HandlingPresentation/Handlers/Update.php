<?php

namespace App\Modules\ContentAdministrator\UseCases\Presentation\HandlingPresentation\Handlers;

use App\Modules\ContentAdministrator\DTO\Presentations\UpdatePresentationDTO;
use App\Modules\ContentAdministrator\Models\Presentation;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Support\Facades\DB;

final class Update implements CaseHandler
{
    private Presentation $presentation;
    private UpdatePresentationDTO $updatePresentationDTO;

    public function __construct(UpdatePresentationDTO $updatePresentationDTO)
    {
        $this->updatePresentationDTO = $updatePresentationDTO;
    }

    public function handle(): Presentation
    {
        DB::transaction(function () {
            $this->presentation = Presentation::find($this->updatePresentationDTO->uuid);

            $this->presentation->update($this->updatePresentationDTO->toArray());

            if(isset($this->updatePresentationDTO->attachment)) {
                $this->presentation->media()->first()->delete();
                $this->presentation->addMedia($this->updatePresentationDTO->attachment)->toMediaCollection(Presentation::$nameOfMediaCollectionForPresentation);
            }
        });

        return $this->presentation;
    }
}
