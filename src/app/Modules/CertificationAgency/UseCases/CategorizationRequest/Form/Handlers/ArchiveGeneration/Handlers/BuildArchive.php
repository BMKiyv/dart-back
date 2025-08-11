<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\ArchiveGeneration\Handlers;

use ZipArchive;
use Illuminate\Http\UploadedFile;
use App\Modules\Core\Models\Media;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class BuildArchive implements CaseHandler
{
    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): void
    {
        $temporaryPath = (new GetTemporaryPath($this->categorizationApplication))->handle() . 'zip';

        $files = (new GetFilesForArchive($this->categorizationApplication))->handle();

        $zip = new ZipArchive();
        $zip->open($temporaryPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        /** @var Media $file */
        foreach ($files as $file) {
            $zip->addFile($file->getPath(), $file->getAttribute('file_name'));
        }

        $zip->close();

        $this->categorizationApplication->clearMediaCollection(CategorizationApplication::$nameOfMediaCollectionForArchive);

        $this->categorizationApplication
            ->addMedia(new UploadedFile($temporaryPath, (new GetNameOfArchive($this->categorizationApplication))->handle()))
            ->toMediaCollection(CategorizationApplication::$nameOfMediaCollectionForArchive);
    }
}
