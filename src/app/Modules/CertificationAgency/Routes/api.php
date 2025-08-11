<?php

use App\Modules\CertificationAgency\Http\Controllers\Categorization\CommentController;
use App\Modules\CertificationAgency\Http\Controllers\Categorization\TableOfHotelCategorizationApplicationController;
use App\Modules\CertificationAgency\Http\Controllers\Categorization\CategorizationHotelFormController;

Route::group(['prefix' => 'hotels'], function () {
  Route::group(['prefix' => 'categorization'], function () {
    Route::group(['prefix' => 'form'], function () {
        Route::get('structure', [CategorizationHotelFormController::class, 'getStructureForRenderingForm'])->withoutMiddleware(['auth:hotel']);
        Route::get('application', [CategorizationHotelFormController::class, 'getCategorizationApplication']);
        Route::get('application/pdf', [CategorizationHotelFormController::class, 'generationPDF']);
        Route::group(['prefix' => 'create'], function () {
            Route::post('full', [CategorizationHotelFormController::class, 'createFullCategorizationRequest']);
            Route::post('as-draft', [CategorizationHotelFormController::class, 'createCategorizationRequestAsDraft']);
        });
    //     Route::post('application/sign', [CategorizationFormController::class, 'signCategorizationRequest']);
        Route::get('application/comments', [CommentController::class, 'getComments']);
        Route::post('application/edit', [CategorizationHotelFormController::class, 'editCategorizationRequest']);
        Route::delete('application', [CategorizationHotelFormController::class, 'deleteCategorizationApplication']);
    });
    Route::get('table', [TableOfHotelCategorizationApplicationController::class, 'getTable']);
    Route::get('table/exists-draft', [TableOfHotelCategorizationApplicationController::class, 'getFlagIndicatingWhetherTheUserHasADraft']);
    Route::get('table/created-application-in-current-period', [TableOfHotelCategorizationApplicationController::class, 'getFlagIndicatingWhetherTheUserCreatedAnApplicationInTheCurrentPeriod']);
  });

  Route::get('search', [TableOfHotelCategorizationApplicationController::class, 'search']);

});