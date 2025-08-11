<?php

namespace App\Modules\TourOperator\Models\Report\CreatedForm;

interface IReportStatus
{
    public const FILING_STATUS_THE_DRAFT = 'draft';
    public const FILING_STATUS_THE_SUBMITTED = 'submitted';

    public const REVIEW_STATUS_THE_WAITING_FOR_SUBMISSION = 'waiting_for_submission';
    public const REVIEW_STATUS_THE_PENDING_REVIEW = 'pending_review';
    public const REVIEW_STATUS_THE_NEEDS_IMPROVEMENT = 'needs_improvement';
    public const REVIEW_STATUS_THE_APPROVED = 'approved';
}
