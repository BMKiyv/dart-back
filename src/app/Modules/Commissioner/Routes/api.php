<?php

use App\Modules\Commissioner\Http\Controllers\Hotel\Voting\VotingController;
use App\Modules\Commissioner\Http\Controllers\Hotel\Voting\TableOfVotingController;
use App\Modules\Commissioner\Http\Controllers\Hotel\CategorizationApplication\CommentController;
use App\Modules\Commissioner\Http\Controllers\Hotel\HistoryVoting\TableOfHistoryVotingController;
use App\Modules\Commissioner\Http\Controllers\Hotel\CategorizationApplication\BaseCategorizationApplicationController;

Route::group(['prefix' => 'hotels'], function () {
    Route::group(['prefix' => 'categorization-applications'], function () {
        Route::group(['prefix' => 'comments'], function () {
            Route::get('', [CommentController::class, 'getComments']);
            Route::post('', [CommentController::class, 'addComment']);
        });
        Route::get('', [BaseCategorizationApplicationController::class, 'getCategorizationApplication']);
    });
    Route::group(['prefix' => 'history-voting'], function () {
        Route::get('table', [TableOfHistoryVotingController::class, 'getTable']);
    });
    Route::group(['prefix' => 'voting'], function () {
        Route::get('table', [TableOfVotingController::class, 'getTable']);
        Route::post('to-vote', [VotingController::class, 'toVote']);
    });
});
