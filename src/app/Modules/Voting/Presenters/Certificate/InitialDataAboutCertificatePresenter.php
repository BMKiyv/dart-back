<?php

namespace App\Modules\Voting\Presenters\Certificate;

use Yaro\Presenter\AbstractPresenter;

final class InitialDataAboutCertificatePresenter extends AbstractPresenter
{
    protected $arrayable = [
        "star_category",
        "name_of_accommodation",
        "name_of_legal_entity",
        "number_of_rooms",
        "number_of_places",
        "address",
    ];

    public function getNameOfLegalEntityPresent(): string
    {
        return $this->model->getRelationValue('hotel')->name_of_legal_entity;
    }

    public function getAddressPresent(): ?string
    {
        return $this->getValueOfCategorizationApplication('cf90e330-f45e-40b0-8904-855a17797452');
    }

    public function getStarCategoryPresent(): ?int
    {
        return $this->getValueOfCategorizationApplication('716e8706-2fc7-40a1-98d5-90b5737ff812');
    }

    public function getNameOfAccommodationPresent(): ?string
    {
        return $this->getValueOfCategorizationApplication('c6a38e47-ccb9-4b40-a9c7-743c93706ff4');
    }

    public function getNumberOfRoomsPresent(): ?string
    {
        return $this->getValueOfCategorizationApplication('cde24534-24e4-453a-a6a8-b88a2cde3e32');
    }

    public function getNumberOfPlacesPresent(): ?string
    {
        return $this->getValueOfCategorizationApplication('b2e0b50a-12fd-4bc3-bc13-4b8e686bee4d');
    }

    private function getValueOfCategorizationApplication(string $criterionUUID)
    {
        return $this->model->criteria()->where('categorization_criterion_uuid', $criterionUUID)->value('value');
    }
}
