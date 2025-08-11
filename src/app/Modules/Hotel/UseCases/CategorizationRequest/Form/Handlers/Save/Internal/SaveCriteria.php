<?php

namespace App\Modules\Hotel\UseCases\CategorizationRequest\Form\Handlers\Save\Internal;

use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\DTO\CategorizationRequest\SaveHotelCategorizationRequestDTO;
use App\Modules\Hotel\UseCases\CategorizationRequest\Form\Handlers\Save\Internal\HandlersForSave\GetHandlerForSave;

final class SaveCriteria implements CaseHandler
{
    private SaveHotelCategorizationRequestDTO $categorizationRequestDTO;

    public function __construct(SaveHotelCategorizationRequestDTO $categorizationRequestDTO) {
        $this->categorizationRequestDTO = $categorizationRequestDTO;
    }

    public function handle(): void
    {
        foreach ($this->categorizationRequestDTO->criterias as $criterion) {
            $handler = (new GetHandlerForSave($criterion->type))->handle();

            (new $handler($this->categorizationRequestDTO->categorizationApplication, $criterion))->handle();
        }
    }
}
