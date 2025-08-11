<?php

namespace App\Modules\Hotel\Models\Categorization\CreatedForm;

interface ICategorizationApplicationStatus
{
    public const FILING_STATUS_THE_DRAFT = 'draft';
    public const FILING_STATUS_THE_SUBMITTED = 'submitted';

    public const REVIEW_STATUS_THE_WAITING_FOR_SUBMISSION = 'waiting_for_submission';
    public const REVIEW_STATUS_THE_PENDING_REVIEW = 'pending_review';
    public const REVIEW_STATUS_THE_WAITING_FOR_VOTING = 'waiting_for_voting';
    public const REVIEW_STATUS_THE_WAITING_FOR_VOTING_DATE = 'waiting_for_voting_date';
    public const REVIEW_STATUS_THE_WAITING_FOR_VOTING_DATE_SIGNED = 'waiting_for_voting_date_signed';
    public const REVIEW_STATUS_THE_DECLINED = 'declined';
    public const REVIEW_STATUS_THE_DOWNGRADE = 'downgrade';
    public const REVIEW_STATUS_THE_NEEDS_IMPROVEMENT = 'needs_improvement';
    public const REVIEW_STATUS_THE_APPROVED = 'approved';
}
