<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form;

use Illuminate\Database\Eloquent\Collection;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\SaveHotelCategorizationRequestDTO;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\CertificationAgency\DTO\CategorizationRequest\EditHotelCategorizationRequestDTO;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\GetStructureForRenderingForm;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\GetCategorizationApplication;
// use App\Modules\Hotel\UseCases\CategorizationRequest\Form\Handlers\Edit\SignCategorizationRequest;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Edit\EditCategorizationRequest;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\CreateFullCategorizationRequest;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Delete\DeleteCategorizationApplication;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\Save\CreateCategorizationRequestAsDraft;

final class CategorizationRequestService
{
    public function getStructureForRenderingForm(?string $uuid = null): Collection
    {
        return (new GetStructureForRenderingForm($uuid))->handle();
    }

    public function getCategorizationApplication(string $uuid): CategorizationApplication
    {
        return (new GetCategorizationApplication($uuid))->handle();
    }

    public function createFullCategorizationRequest(SaveHotelCategorizationRequestDTO $categorizationRequestDTO): CategorizationApplication
    {
        return (new CreateFullCategorizationRequest($categorizationRequestDTO))->handle();
    }

    public function createCategorizationRequestAsDraft(SaveHotelCategorizationRequestDTO $categorizationRequestDTO): CategorizationApplication
    {
        return (new CreateCategorizationRequestAsDraft($categorizationRequestDTO))->handle();
    }

    public function editCategorizationRequest(EditHotelCategorizationRequestDTO $categorizationRequestDTO): CategorizationApplication
    {
        return (new EditCategorizationRequest($categorizationRequestDTO))->handle();
    }

    // public function signCategorizationRequest(string $rawSign, string $uuid): CategorizationApplication
    // {
    //     return (new SignCategorizationRequest($rawSign, $uuid))->handle();
    // }

    public function deleteCategorizationApplication(string $uuid): void
    {
        (new DeleteCategorizationApplication($uuid))->handle();
    }
}
