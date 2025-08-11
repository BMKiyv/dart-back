<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\Certificate\Handlers\Handlers;

use App\Modules\Hotel\Models\Hotel;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\HotelCertificate;
use App\Modules\Voting\DTO\BaseDataAboutCertificateDTO;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\Core\Models\GEO\State;

final class SaveDataAboutCertificate implements CaseHandler
{
    private Hotel $hotel;
    private BaseDataAboutCertificateDTO $certificateDTO;

    public function __construct(BaseDataAboutCertificateDTO $certificateDTO)
    {
        $this->certificateDTO = $certificateDTO;
    }

    public function handle(): void
    {
        /** @var CategorizationApplication $categorizationApplication */
        $categorizationApplication = CategorizationApplication::find($this->certificateDTO->categorization_application_uuid);

        /** @var Hotel $hotel */
        $this->hotel = $categorizationApplication->getRelationValue('hotel');

        $this->certificateDTO->notes = HotelCertificate::NOTE_THE_SUSPEND_CERTIFICATE;

        $currentCertificate = $this->hotel->certificateHistory()
            ->where('created_at', '>=', $categorizationApplication->getAttributeValue('created_at'))
            ->latest()
            ->first();

        if ($currentCertificate) {
            $currentCertificate->update($this->certificateDTO->getBaseData());
        } else {
            $currentCertificate = $this->createCertificate();
        }

        if (isset($this->certificateDTO->attachment)) {
            $currentCertificate->clearMediaCollection(HotelCertificate::$nameOfMediaCollectionForAttachmentOfGroundsForGranting);
            $currentCertificate->addMedia($this->certificateDTO->attachment)->toMediaCollection(HotelCertificate::$nameOfMediaCollectionForAttachmentOfGroundsForGranting);
        }
    }

    private function createCertificate(): HotelCertificate
    {
        $data = $this->certificateDTO->getBaseData();

        $data['title'] = $this->hotel->getAttribute('name_of_legal_entity');
        $data['certificate_series'] = $this->buildCertificateSeries();
        $data['certificate_number'] = $this->buildCertificateNumber();

        return $this->hotel->certificateHistory()->create($data);
    }

    private function buildCertificateSeries(): string
    {
        $index = null;

        $settlement = $this->hotel->getRelationValue('settlement');

        if($settlement && $settlement->katottg === 'UA80000000000093317') {
            $state = State::where(['katottg' => 'UA80000000000093317'])->first();
            $index = $state->index;
        } else {
            $index = $this->hotel->getRelationValue('state')->index;
        }
        return $index;
    }

    private function buildCertificateNumber(): string
    {
        $previousNumber = HotelCertificate::max('certificate_number') ?? 0;

        return $previousNumber + 1;
    }
}
