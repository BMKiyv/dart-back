<?php

use App\Modules\Hotel\Http\Controllers\Categorization\CommentController;
use App\Modules\Hotel\Http\Controllers\Categorization\CategorizationFormController;
use App\Modules\Hotel\Http\Controllers\Categorization\TableOfCategorizationApplicationController;

Route::group(['prefix' => 'categorization'], function () {
    Route::group(['prefix' => 'form'], function () {
        Route::get('structure', [CategorizationFormController::class, 'getStructureForRenderingForm'])->withoutMiddleware(['auth:hotel']);
        Route::get('application', [CategorizationFormController::class, 'getCategorizationApplication']);
        Route::get('application/pdf', [CategorizationFormController::class, 'generationPDF']);
        Route::group(['prefix' => 'create'], function () {
            Route::post('full', [CategorizationFormController::class, 'createFullCategorizationRequest']);
            Route::post('as-draft', [CategorizationFormController::class, 'createCategorizationRequestAsDraft']);
        });
        Route::post('application/sign', [CategorizationFormController::class, 'signCategorizationRequest']);
        Route::get('application/comments', [CommentController::class, 'getComments']);
        Route::post('application/edit', [CategorizationFormController::class, 'editCategorizationRequest']);
        Route::delete('application', [CategorizationFormController::class, 'deleteCategorizationApplication']);
    });
    Route::get('table', [TableOfCategorizationApplicationController::class, 'getTable']);
    Route::get('table/exists-draft', [TableOfCategorizationApplicationController::class, 'getFlagIndicatingWhetherTheUserHasADraft']);
    Route::get('table/created-application-in-current-period', [TableOfCategorizationApplicationController::class, 'getFlagIndicatingWhetherTheUserCreatedAnApplicationInTheCurrentPeriod']);
});
