<?php

use App\Modules\TourOperator\Http\Controllers\Report\ReportController;
use App\Modules\TourOperator\Http\Controllers\Report\CommentController;
use App\Modules\TourOperator\Http\Controllers\Report\TableOfReportsController;

Route::group(['prefix' => 'report'], function () {
    Route::group(['prefix' => 'form'], function () {
        Route::get('', [ReportController::class, 'getReport'])->withoutMiddleware(['auth:tour_operator']);
        Route::delete('', [ReportController::class, 'deleteReport']);
        Route::get('structure', [ReportController::class, 'getStructureForRenderingForm'])->withoutMiddleware(['auth:tour_operator']);
        Route::post('create-draft', [ReportController::class, 'createReportAsDraft']);
        Route::post('/edit', [ReportController::class, 'editReport']);
        Route::post('sign', [ReportController::class, 'signReport']);
        Route::get('/comments', [CommentController::class, 'getComments'])->withoutMiddleware(['auth:tour_operator']);
    });

    Route::get('table', [TableOfReportsController::class, 'getTable']);
    Route::get('table/exists-draft', [TableOfReportsController::class, 'getFlagIndicatingWhetherTheUserHasADraft']);
    Route::get('table/created-report-in-current-period', [TableOfReportsController::class, 'getFlagIndicatingWhetherTheUserCreatedAReportInTheCurrentPeriod']);
});
