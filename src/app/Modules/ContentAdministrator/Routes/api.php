<?php

use App\Modules\ContentAdministrator\Http\Controllers\News\NewsController;
use App\Modules\ContentAdministrator\Http\Controllers\News\TableOfNewsController;
use App\Modules\ContentAdministrator\Http\Controllers\Presentation\PresentationController;
use App\Modules\ContentAdministrator\Http\Controllers\TourismReport\TourismReportController;
use App\Modules\ContentAdministrator\Http\Controllers\Presentation\TableOfPresentationsController;
use App\Modules\ContentAdministrator\Http\Controllers\TourismReport\TableOfTourismReportsController;
use App\Modules\ContentAdministrator\Http\Controllers\ResearchFile\ResearchFileController;
use App\Modules\ContentAdministrator\Http\Controllers\ResearchFile\TableOfResearchFileController;

Route::group(['prefix' => 'news'], function () {
    Route::get('table', [TableOfNewsController::class, 'getTable']);
    Route::get('/', [NewsController::class, 'get']);
    Route::delete('/', [NewsController::class, 'delete']);
    Route::post('create', [NewsController::class, 'create']);
    Route::post('update', [NewsController::class, 'update']);
});

Route::group(['prefix' => 'statistics'], function () {
    Route::group(['prefix' => 'tourism-reports'], function () {
        Route::get('archive', [TourismReportController::class, 'getTourismReports']);
        Route::get('table', [TableOfTourismReportsController::class, 'getTable']);
        Route::post('upload', [TourismReportController::class, 'uploadQuarterlyReport']);
        Route::get('link-to-template', [TourismReportController::class, 'getURLOfTemplate']);
    });
});

Route::group(['prefix' => 'presentations'], function () {
    Route::get('/', [PresentationController::class, 'get']);
    Route::delete('/', [PresentationController::class, 'delete']);
    Route::post('create', [PresentationController::class, 'create']);
    Route::post('update', [PresentationController::class, 'update']);
    Route::get('table', [TableOfPresentationsController::class, 'getTable']);
});

Route::group(['prefix' => 'research-files'], function () {
    Route::get('/', [ResearchFileController::class, 'get']);
    Route::delete('/', [ResearchFileController::class, 'delete']);
    Route::post('create', [ResearchFileController::class, 'create']);
    Route::post('update', [ResearchFileController::class, 'update']);
    Route::get('table', [TableOfResearchFileController::class, 'getTable']);
});
