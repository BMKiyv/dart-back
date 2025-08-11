<?php

use App\Modules\PresidingCommissioner\Http\Controllers\Hotel\Voting\VotingController;
use App\Modules\PresidingCommissioner\Http\Controllers\TourOperator\Report\TableOfReportsController;
use App\Modules\PresidingCommissioner\Http\Controllers\Hotel\CategorizationApplication\CommentController;
use App\Modules\PresidingCommissioner\Http\Controllers\Hotel\HistoryVoting\TableOfHistoryVotingController;
use App\Modules\PresidingCommissioner\Http\Controllers\Hotel\CategorizationApplication\TableOfVotingController;
use App\Modules\PresidingCommissioner\Http\Controllers\Hotel\CategorizationApplication\BaseCategorizationApplicationController;

Route::group(['prefix' => 'hotels'], function () {
    Route::group(['prefix' => 'categorization-applications'], function () {
        Route::get('comments', [CommentController::class, 'getComments']);
        Route::post('comments', [CommentController::class, 'addComment']);
        Route::get('', [BaseCategorizationApplicationController::class, 'getCategorizationApplication']);
        Route::post('set/voting-date', [BaseCategorizationApplicationController::class, 'setVotingDateInCategorizationApplication']);
        Route::post('voting-date/sign', [BaseCategorizationApplicationController::class, 'signVotingDateInCategorizationApplication']);
    });
    Route::group(['prefix' => 'voting'], function () {
        Route::get('table', [TableOfVotingController::class, 'getTable']);
        Route::post('to-vote', [VotingController::class, 'toVote']);
    });
    Route::group(['prefix' => 'history-voting'], function () {
        Route::get('table', [TableOfHistoryVotingController::class, 'getTable']);
    });
});

Route::get('tour-operators/reports/table', [TableOfReportsController::class, 'getTable']);
