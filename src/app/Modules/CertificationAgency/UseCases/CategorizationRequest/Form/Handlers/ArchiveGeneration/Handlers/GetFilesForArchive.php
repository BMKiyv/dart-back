<?php

namespace App\Modules\CertificationAgency\UseCases\CategorizationRequest\Form\Handlers\ArchiveGeneration\Handlers;

use App\Modules\Core\Models\Media;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\Hotel\Models\Categorization\CategorizationCriterion;
use Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection;
use App\Modules\Hotel\Models\Categorization\CreatedForm\CategorizationApplication;

final class GetFilesForArchive implements CaseHandler
{
    private CategorizationApplication $categorizationApplication;

    public function __construct(CategorizationApplication $categorizationApplication)
    {
        $this->categorizationApplication = $categorizationApplication;
    }

    public function handle(): MediaCollection
    {
        $criterionAsAttachments = $this->categorizationApplication
            ->criteria()
            ->whereHas('applicationCriterion', function (Builder $builder) {
                $builder->where(function (Builder $builder) {
                    $builder->where('type', CategorizationCriterion::TYPE_THE_IMAGE);
                    $builder->orWhere('type', CategorizationCriterion::TYPE_THE_IMAGES);
                    $builder->orWhere('type', CategorizationCriterion::TYPE_THE_FILE);
                    $builder->orWhere('type', CategorizationCriterion::TYPE_THE_FILES);
                });
            })
            ->pluck('uuid');

        $attachments = Media::query()->whereIn('model_id', $criterionAsAttachments)->get();

        $attachments->add($this->categorizationApplication->getFirstMedia(CategorizationApplication::$nameOfMediaCollectionForPDF));

        return $attachments;
    }
}
