<?php

use App\Modules\Dart\Http\Controllers\TourOperator\Report\BaseReportController;
use App\Modules\Dart\Http\Controllers\TourOperator\Report\TableOfReportsController;
use App\Modules\Dart\Http\Controllers\Hotel\HistoryVoting\BaseHistoryVotingController;
use App\Modules\Dart\Http\Controllers\Hotel\CategorizationApplication\CommentController;
use App\Modules\Dart\Http\Controllers\Hotel\HistoryVoting\TableOfHistoryVotingController;
use App\Modules\Dart\Http\Controllers\TourOperator\Report\CommentController as CommentOfReportController;
use App\Modules\Dart\Http\Controllers\Hotel\CategorizationApplication\BaseCategorizationApplicationController;
use App\Modules\Dart\Http\Controllers\Hotel\CategorizationApplication\TableOfCategorizationApplicationsController;

Route::group(['prefix' => 'hotels'], function () {
    Route::group(['prefix' => 'categorization-applications'], function () {
        Route::get('table', [TableOfCategorizationApplicationsController::class, 'getTable']);
        Route::get('', [BaseCategorizationApplicationController::class, 'getCategorizationApplication']);
        Route::post('transfer-to-commission', [BaseCategorizationApplicationController::class, 'transferCategorizationApplicationToCommission']);
        Route::post('return-to-refinement', [BaseCategorizationApplicationController::class, 'returnCategorizationApplicationToRefinement']);
        Route::get('return-to-refinement/flag-indicating-whether-dart-added-comment', [BaseCategorizationApplicationController::class, 'getFlagIndicatingWhetherTheDARTAddedComment']);
        Route::group(['prefix' => 'comments'], function () {
            Route::get('', [CommentController::class, 'getComments']);
            Route::post('', [CommentController::class, 'addComment']);
        });
    });
    Route::group(['prefix' => 'history-voting'], function () {
        Route::get('table', [TableOfHistoryVotingController::class, 'getTable']);
        Route::get('', [BaseHistoryVotingController::class, 'getCategorizationApplication']);
    });
});

Route::group(['prefix' => 'tour-operators'], function () {
    Route::group(['prefix' => 'reports'], function () {
        Route::get('table', [TableOfReportsController::class, 'getTable']);
        Route::post('comments/add', [CommentOfReportController::class, 'addComment']);
        Route::group(['prefix' => 'actions'], function () {
            Route::post('approve', [BaseReportController::class, 'approveReport']);
            Route::post('return-to-refinement', [BaseReportController::class, 'returnReportToRefinement']);
            Route::get('return-to-refinement/flag-indicating-whether-dart-added-comment', [BaseReportController::class, 'getFlagIndicatingWhetherTheDARTAddedComment']);
        });
    });
});
