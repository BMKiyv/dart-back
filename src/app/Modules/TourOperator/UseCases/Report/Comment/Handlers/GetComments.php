<?php

namespace App\Modules\TourOperator\UseCases\Report\Comment\Handlers;

use Illuminate\Support\Facades\Auth;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\UseCases\CaseHandler;
use Illuminate\Database\Eloquent\Collection;

final class GetComments implements CaseHandler
{
    public string $reportUUID;

    public function __construct(string $reportUUID)
    {
        $this->reportUUID = $reportUUID;
    }

    public function handle(): Collection
    {
       if(Auth::user()->role === User::ROLE_THE_TOUR_OPERATOR) {
           $comments = (new GetCommentsForRoleTheTourOperator($this->reportUUID))->handle();
       } else {
           $comments = (new GetAllComments($this->reportUUID))->handle();
       }

       return $comments;
    }
}
