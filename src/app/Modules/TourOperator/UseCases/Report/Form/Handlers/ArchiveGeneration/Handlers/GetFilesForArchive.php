<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\ArchiveGeneration\Handlers;

use App\Modules\Core\Models\Media;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;
use Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection;
use App\Modules\TourOperator\Models\Report\CreatedForm\Report;

final class GetFilesForArchive implements CaseHandler
{
    private Report $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function handle(): MediaCollection
    {
        $criterionAsAttachments = $this->report
            ->criteria()
            ->whereHas('reportCriterion', function (Builder $builder) {
                $builder->where(function (Builder $builder) {
                    $builder->where('type', CategorizationCriterion::TYPE_THE_IMAGE);
                    $builder->orWhere('type', CategorizationCriterion::TYPE_THE_IMAGES);
                    $builder->orWhere('type', CategorizationCriterion::TYPE_THE_FILE);
                    $builder->orWhere('type', CategorizationCriterion::TYPE_THE_FILES);
                });
            })
            ->pluck('uuid');

        $attachments = Media::query()->whereIn('model_id', $criterionAsAttachments)->get();

        $attachments->add($this->report->getFirstMedia(report::$nameOfMediaCollectionForPDF));

        return $attachments;
    }
}
