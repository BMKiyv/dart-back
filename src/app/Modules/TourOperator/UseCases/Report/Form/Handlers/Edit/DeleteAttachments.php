<?php

namespace App\Modules\TourOperator\UseCases\Report\Form\Handlers\Edit;

use App\Modules\Core\Models\Media;
use App\Modules\Core\UseCases\CaseHandler;
use App\Modules\TourOperator\DTO\Report\EditReportDTO;
use App\Modules\TourOperator\Models\Report\CreatedForm\CriterionValue;

final class DeleteAttachments implements CaseHandler
{
    private EditReportDTO $editReportDTO;

    public function __construct(EditReportDTO $editReportDTO)
    {
        $this->editReportDTO = $editReportDTO;
    }

    public function handle(): void
    {
        $attachments = Media::query()
            ->whereIn('model_id', $this->editReportDTO->report->criteria()->pluck('uuid'))
            ->whereIn((new Media)->getKeyName(), $this->editReportDTO->deleteAttachments);

        foreach ($attachments->cursor() as $attachment) {
            $this->removeCriterionIfThisSingleAttachment($attachment, $attachment->model);

            $attachment->delete();
        }
    }

    private function removeCriterionIfThisSingleAttachment(Media $attachment, CriterionValue $criterion): void
    {
        if($criterion->media->count() === 1) {
            $attachment->model->delete();
        }
    }
}
