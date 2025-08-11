<?php

use App\Modules\Core\Http\Controllers\GEOController;

Route::group(['prefix' => 'geo'], function () {
    Route::get('continents', [GEOController::class, 'getContinents']);
    Route::get('countries', [GEOController::class, 'getCountries']);
    Route::get('states', [GEOController::class, 'getStates']);
    Route::get('districts', [GEOController::class, 'getDistricts']);
    Route::get('settlement', [GEOController::class, 'getSettlements']);
});
