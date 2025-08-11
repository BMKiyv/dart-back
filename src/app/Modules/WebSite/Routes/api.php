<?php

use App\Modules\WebSite\Http\Controllers\NewsController;
use App\Modules\WebSite\Http\Controllers\Registry\RegistryController;
use App\Modules\WebSite\Http\Controllers\Presentation\PresentationController;
use App\Modules\WebSite\Http\Controllers\Registry\TableTheRegistryController;
use App\Modules\WebSite\Http\Controllers\Statistics\TableOfStatisticsController;
use App\Modules\WebSite\Http\Controllers\ResearchFile\ResearchFileController;

Route::get('news', [NewsController::class, 'getAllNews']);
Route::get('news/recent', [NewsController::class, 'getLatestNews']);
Route::get('news/tags', [NewsController::class, 'getAllTags']);

Route::group(['prefix' => 'registry'], function () {
    Route::get('table', [TableTheRegistryController::class, 'getTable']);
    Route::group(['prefix' => 'std'], function () {
        Route::get('hotel', [RegistryController::class, 'getSTDTheHotel']);
        Route::get('tour-operator', [RegistryController::class, 'getSTDTheTourOperator']);
    });

    Route::get('search/basic', [RegistryController::class, 'basicSearch']);
});

 Route::group(['prefix' => 'statistics'], function () {
     Route::get('table', [TableOfStatisticsController::class, 'getTable']);
     Route::get('table/tourism-reports', [TableOfStatisticsController::class, 'getSavedTourismReports']);
     Route::get('regions/hotels', [TableOfStatisticsController::class, 'getHotelsByRegions']);
     Route::get('regions/tour-operators', [TableOfStatisticsController::class, 'getTourOperatorsByRegions']);
     Route::get('tax/tax-revenues', [TableOfStatisticsController::class, 'getTaxRevenuesTotalByPrevYear']);
     Route::get('tax/tax-revenues/table', [TableOfStatisticsController::class, 'getTaxRevenuesEqualTable']);
     Route::get('tax/tourism-tax', [TableOfStatisticsController::class, 'getTourismTaxTotalByPrevYear']);
     Route::get('tax/tourism-tax/table', [TableOfStatisticsController::class, 'getTourismTaxEqualTable']);
     Route::get('tax/total', [TableOfStatisticsController::class, 'getTaxRevenuesTotal']);
     Route::get('total', [TableOfStatisticsController::class, 'getStatisticTotal']);
 });

Route::get('presentations/table', [PresentationController::class, 'getAllPresentations']);

Route::get('research-files/table', [ResearchFileController::class, 'getAll']);
