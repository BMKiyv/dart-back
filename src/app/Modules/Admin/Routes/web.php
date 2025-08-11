<?php

Route::group(Jarboe::routeGroupOptions(), function () {
    Jarboe::crud('geo/states', 'GEO\StateController');
    Jarboe::crud('geo/districts', 'GEO\DistrictController');
    Jarboe::crud('geo/settlements', 'GEO\SettlementController');

    Jarboe::crud('hotel/settings', 'Hotel\CategorizationApplication\ApplicationSettingController');
    Jarboe::crud('hotel/groups', 'Hotel\CategorizationApplication\GroupController');
    Jarboe::crud('hotel/subgroups', 'Hotel\CategorizationApplication\SubGroupController');
    Jarboe::crud('hotel/criterias', 'Hotel\CategorizationApplication\CategorizationCriterionController');

    Jarboe::crud('tour-operator/settings', 'TourOperator\Report\ReportSettingController');
    Jarboe::crud('tour-operator/groups', 'TourOperator\Report\GroupController');
    Jarboe::crud('tour-operator/subgroups', 'TourOperator\Report\SubGroupController');
    Jarboe::crud('tour-operator/criterias', 'TourOperator\Report\ReportCriterionController');
});
