<?php

use App\Modules\DeputyPresidingCommissioner\Http\Controllers\Hotel\Voting\TableOfVotingController;
use App\Modules\DeputyPresidingCommissioner\Http\Controllers\TourOperator\Report\TableOfReportsController;
use App\Modules\DeputyPresidingCommissioner\Http\Controllers\Hotel\CategorizationApplication\CommentController;
use App\Modules\DeputyPresidingCommissioner\Http\Controllers\Hotel\HistoryVoting\TableOfHistoryVotingController;
use App\Modules\DeputyPresidingCommissioner\Http\Controllers\Hotel\CategorizationApplication\BaseCategorizationApplicationController;

Route::group(['prefix' => 'hotels'], function () {
    Route::group(['prefix' => 'categorization-applications'], function () {
        Route::get('comments', [CommentController::class, 'getComments']);
        Route::post('comments', [CommentController::class, 'addComment']);
        Route::get('', [BaseCategorizationApplicationController::class, 'getCategorizationApplication']);
    });
    Route::group(['prefix' => 'history-voting'], function () {
        Route::get('table', [TableOfHistoryVotingController::class, 'getTable']);
    });
    Route::group(['prefix' => 'voting'], function () {
        Route::get('table', [TableOfVotingController::class, 'getTable']);
    });
});

Route::get('tour-operators/reports/table', [TableOfReportsController::class, 'getTable']);
