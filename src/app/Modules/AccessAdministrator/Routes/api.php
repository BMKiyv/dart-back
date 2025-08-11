<?php

use App\Modules\AccessAdministrator\Http\Controllers\BaseUserController;
use App\Modules\AccessAdministrator\Http\Controllers\Dart\DartController;
use App\Modules\AccessAdministrator\Http\Controllers\Dart\TableOfDartsController;
use App\Modules\AccessAdministrator\Http\Controllers\Hotel\TableOfHotelsController;
use App\Modules\AccessAdministrator\Http\Controllers\EventLog\TableOfEventLogController;
use App\Modules\AccessAdministrator\Http\Controllers\Commissioner\CommissionerController;
use App\Modules\AccessAdministrator\Http\Controllers\TourOperator\TableOfTourOperatorsController;
use App\Modules\AccessAdministrator\Http\Controllers\Commissioner\TableOfCommissionersController;
use App\Modules\AccessAdministrator\Http\Controllers\AccessAdministrator\AccessAdministratorController;
use App\Modules\AccessAdministrator\Http\Controllers\ContentAdministrator\ContentAdministratorController;
use App\Modules\AccessAdministrator\Http\Controllers\AccessAdministrator\TableOfAccessAdministratorsController;
use App\Modules\AccessAdministrator\Http\Controllers\ContentAdministrator\TableOfContentAdministratorsController;
use App\Modules\AccessAdministrator\Http\Controllers\SecretaryOfTheCommission\SecretaryOfTheCommissionController;
use App\Modules\AccessAdministrator\Http\Controllers\PresidingCommissioner\TableOfPresidingCommissionersController;
use App\Modules\AccessAdministrator\Http\Controllers\DeputyPresidingCommissioner\DeputyPresidingCommissionerController;
use App\Modules\AccessAdministrator\Http\Controllers\SecretaryOfTheCommission\TableOfSecretaryOfTheCommissionsController;
use App\Modules\AccessAdministrator\Http\Controllers\DeputyPresidingCommissioner\TableOfDeputyPresidingCommissionersController;
use App\Modules\AccessAdministrator\Http\Controllers\CertificationAgency\TableOfCertificationAgenciesController;
use App\Modules\AccessAdministrator\Http\Controllers\CertificationAgency\CertificationAgencyController;

Route::group(['prefix' => 'users'], function () {
    Route::get('/', [BaseUserController::class, 'getUser']);

    Route::get('table', [TableOfAccessAdministratorsController::class, 'getTable']);
    Route::post('create', [AccessAdministratorController::class, 'create']);
    Route::post('update', [AccessAdministratorController::class, 'update']);

    Route::group(['prefix' => 'hotels'], function () {
        Route::get('table', [TableOfHotelsController::class, 'getTable']);
    });

    Route::group(['prefix' => 'tour-operators'], function () {
        Route::get('table', [TableOfTourOperatorsController::class, 'getTable']);
    });

    Route::group(['prefix' => 'darts'], function () {
        Route::get('table', [TableOfDartsController::class, 'getTable']);

        Route::post('create', [DartController::class, 'create']);
        Route::post('update', [DartController::class, 'update']);
    });

    Route::group(['prefix' => 'presiding-commissioners'], function () {
        Route::get('table', [TableOfPresidingCommissionersController::class, 'getTable']);
    });

    Route::group(['prefix' => 'deputy-presiding-commissioners'], function () {
        Route::get('table', [TableOfDeputyPresidingCommissionersController::class, 'getTable']);

        Route::post('create', [DeputyPresidingCommissionerController::class, 'create']);
        Route::post('update', [DeputyPresidingCommissionerController::class, 'update']);
    });

    Route::group(['prefix' => 'secretary-of-the-commissions'], function () {
        Route::get('table', [TableOfSecretaryOfTheCommissionsController::class, 'getTable']);

        Route::post('create', [SecretaryOfTheCommissionController::class, 'create']);
        Route::post('update', [SecretaryOfTheCommissionController::class, 'update']);
    });

    Route::group(['prefix' => 'commissioners'], function () {
        Route::get('table', [TableOfCommissionersController::class, 'getTable']);

        Route::post('create', [CommissionerController::class, 'create']);
        Route::post('update', [CommissionerController::class, 'update']);
    });

    Route::group(['prefix' => 'content-administrators'], function () {
        Route::get('table', [TableOfContentAdministratorsController::class, 'getTable']);

        Route::post('create', [ContentAdministratorController::class, 'create']);
        Route::post('update', [ContentAdministratorController::class, 'update']);
    });


    Route::group(['prefix' => 'certification-agencies'], function () {
        Route::get('table', [TableOfCertificationAgenciesController::class, 'getTable']);

        Route::post('create', [CertificationAgencyController::class, 'create']);
        Route::post('update', [CertificationAgencyController::class, 'update']);
    });
});

Route::group(['prefix' => 'event-log'], function () {
    Route::get('table', [TableOfEventLogController::class, 'getTable']);
    Route::get('actions', [TableOfEventLogController::class, 'getAllActionsForBuildingSelectFilter']);
});

