<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\ArchiveGeneration\Handlers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\UploadedFile;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\GetCategorizationApplication;
use App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\GetStructureForRenderingForm;

final class BuildPDF implements CaseHandler
{
    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): void
    {
        $temporaryPath = (new GetTemporaryPath($this->categorizationApplication))->handle();

        $structure = (new GetStructureForRenderingForm($this->categorizationApplication->getKey()))->handle()->toArray();
        $categorizationApplication = (new GetCategorizationApplication($this->categorizationApplication->getKey()))->handle();
        $categorizationApplication = $categorizationApplication->toArray()['criteria']->keyBy('categorization_criterion_uuid')->toArray();

        $pdf = PDF::loadView('hotel::categorization_application_to_pdf.index', compact('categorizationApplication', 'structure'));

        $pdf->save($temporaryPath);

        $this->categorizationApplication->clearMediaCollection(CategorizationApplication::$nameOfMediaCollectionForPDF);

        $this->categorizationApplication
            ->addMedia(new UploadedFile($temporaryPath, config('hotel_application_settings.name_of_file_the_categorization_application_pdf')))
            ->toMediaCollection(CategorizationApplication::$nameOfMediaCollectionForPDF);
    }
}
