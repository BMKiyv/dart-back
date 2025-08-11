<?php

/**
 * Routes for REST-API of authorization
 */

use App\Modules\Authorization\Http\Controllers\AuthUserController;

Route::group(['middleware' => 'logging'], static function () {
    Route::delete('ecp', [AuthUserController::class, 'deleteECPKey']);
    Route::post('set-ecp', [AuthUserController::class, 'setECPKeyForSignIn']);
    Route::group(['prefix' => 'sign-in/through'], static function () {
        Route::post('ecp', [AuthUserController::class, 'signInThroughECP']);
        Route::post('basic-credentials', [AuthUserController::class, 'signInThroughBasicCredentials']);
    });
//    Route::post('reset-password', [AuthUserController::class, 'resetPassword'])->name('user.reset-password');
//    Route::post('reset-password-confirm', [AuthUserController::class, 'resetPasswordConfirm'])->name('user.reset-password-confirm');
    Route::post('logout', [AuthUserController::class, 'logout']);
    Route::post('refresh', [AuthUserController::class, 'refresh']);
    Route::get('user', [AuthUserController::class, 'me']);
});
