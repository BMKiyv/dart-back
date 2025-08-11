<?php

namespace App\Modules\ContentAdministrator\UseCases\Presentation\HandlingPresentation\Handlers;

use App\Modules\ContentAdministrator\DTO\Presentations\CreatePresentationDTO;
use App\Modules\ContentAdministrator\Models\Presentation;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final class Create implements CaseHandler
{
    private Presentation $presentation;
    private CreatePresentationDTO $createPresentationDTO;

    public function __construct(CreatePresentationDTO $createPresentationDTO)
    {
        $this->createPresentationDTO = $createPresentationDTO;
    }

    public function handle(): Presentation
    {
        $this->createPresentationDTO->author_uuid = Auth::id();

        DB::transaction(function () {
            $this->presentation = Presentation::create($this->createPresentationDTO->toArray());

            $this->presentation->addMedia($this->createPresentationDTO->attachment)->toMediaCollection(Presentation::$nameOfMediaCollectionForPresentation);
        });

        return $this->presentation;
    }
}
