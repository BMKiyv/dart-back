<?php

namespace App\Modules\Voting\UseCases\Hotel\Handlers\Certificate\Handlers\Handlers\GenerateCertificate;

use Illuminate\Http\UploadedFile;
use App\Modules\Hotel\Models\Hotel;
use App\Modules\Hotel\Models\HotelCertificate;
use App\Modules\Voting\Models\Hotel\VotingForHotelCategorization;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class RunGenerateCertificate
{
    private VotingForHotelCategorization $voting;

    public function __construct(VotingForHotelCategorization $voting)
    {
        $this->voting = $voting;
    }

    public function handle(): void
    {
        /** @var CategorizationApplication $categorizationApplication */
        $categorizationApplication = $this->voting->getRelationValue('categorizationApplication');

        /** @var $hotel Hotel */
        $hotel = $categorizationApplication->getRelationValue('hotel');

        /** @var $certificate HotelCertificate */
        $certificate = $hotel->certificateHistory()
            ->where('created_at', '>=', $categorizationApplication->getAttributeValue('created_at'))
            ->latest()
            ->first();

        $temporaryPath = (new GetTemporaryPath($hotel))->handle();

        (new PrepareCertificate($temporaryPath, $certificate, $categorizationApplication))->handle();

        $certificate->addMedia(
            (new UploadedFile($temporaryPath, (new GetNameOfFile($hotel))->handle()))
        )->toMediaCollection(HotelCertificate::$nameOfMediaCollectionForCertificate);

        $hotel->certificateHistory()
            ->latest()
            ->update([
                'notes' => HotelCertificate::NOTE_THE_SUSPEND_CERTIFICATE,
            ]);

        $certificate->update(['notes' => HotelCertificate::NOTE_THE_VALID_CERTIFICATE]);
    }
}
