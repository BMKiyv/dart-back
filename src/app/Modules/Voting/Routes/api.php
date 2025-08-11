<?php

use App\Modules\Voting\Http\Controllers\VotingController;
use App\Modules\Voting\Http\Controllers\CertificateController;

Route::get('/', [VotingController::class, 'getShortResultOfVote']);
Route::get('participants/table', [VotingController::class, 'getTableOfParticipants']);
Route::post('sign-voting-result', [VotingController::class, 'signVotingResult']);

Route::group(['prefix' => 'certificate'], function () {
    Route::get('initial-data-about-certificate', [CertificateController::class, 'getInitialDataAboutCertificate']);
    Route::post('save-data-about-certificate', [CertificateController::class, 'saveDataAboutCertificate']);
});

