<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\ArchiveGeneration\Handlers;

use ZipArchive;
use Illuminate\Http\UploadedFile;
use App\Modules\Core\Models\Media;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class BuildArchive implements CaseHandler
{
    private Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function handle(): void
    {
        $temporaryPath = (new GetTemporaryPath($this->report))->handle() . 'zip';

        $files = (new GetFilesForArchive($this->report))->handle();

        $zip = new ZipArchive();
        $zip->open($temporaryPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        /** @var Media $file */
        foreach ($files as $file) {
            $zip->addFile($file->getPath(), $file->getAttribute('file_name'));
        }

        $zip->close();

        $this->report->clearMediaCollection(Report::$nameOfMediaCollectionForArchive);

        $this->report
            ->addMedia(new UploadedFile($temporaryPath, (new GetNameOfArchive($this->report))->handle()))
            ->toMediaCollection(Report::$nameOfMediaCollectionForArchive);
    }
}
