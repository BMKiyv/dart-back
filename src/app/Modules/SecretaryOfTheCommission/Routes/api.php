<?php

use App\Modules\SecretaryOfTheCommission\Http\Controllers\Hotel\Voting\TableOfVotingController;
use App\Modules\SecretaryOfTheCommission\Http\Controllers\Hotel\CategorizationApplication\CommentController;
use App\Modules\SecretaryOfTheCommission\Http\Controllers\Hotel\HistoryVoting\TableOfHistoryVotingController;
use App\Modules\SecretaryOfTheCommission\Http\Controllers\Hotel\CategorizationApplication\BaseCategorizationApplicationController;
use App\Modules\SecretaryOfTheCommission\Http\Controllers\Hotel\CategorizationApplication\TableOfCategorizationApplicationsController;

Route::group(['prefix' => 'hotels'], function () {
    Route::group(['prefix' => 'categorization-applications'], function () {
        Route::get('comments', [CommentController::class, 'getComments']);
        Route::post('comments', [CommentController::class, 'addComment']);
        Route::get('table', [TableOfCategorizationApplicationsController::class, 'getTable']);
        Route::get('', [BaseCategorizationApplicationController::class, 'getCategorizationApplication']);
        Route::post('set/voting-date', [BaseCategorizationApplicationController::class, 'setVotingDateInCategorizationApplication']);
        Route::post('voting-date/sign', [BaseCategorizationApplicationController::class, 'signVotingDateInCategorizationApplication']);
    });
    Route::group(['prefix' => 'history-voting'], function () {
        Route::get('table', [TableOfHistoryVotingController::class, 'getTable']);
    });
    Route::group(['prefix' => 'voting'], function () {
        Route::get('table', [TableOfVotingController::class, 'getTable']);
    });
});
