<?php

namespace App\Modules\TourOperator\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\TourOperator\Database\Seeders\InitialDependencies\ReportSettingsSeeders;
use App\Modules\TourOperator\Database\Seeders\InitialDependencies\TypesOfActivitySeeders;
use App\Modules\TourOperator\Database\Seeders\InitialDependencies\HeadQualificationSeeders;
use App\Modules\TourOperator\Database\Seeders\InitialDependencies\InitialDataForReportSeeders;
use App\Modules\TourOperator\Database\Seeders\InitialDependencies\AvailabilityInformationSeeders;
use App\Modules\TourOperator\Database\Seeders\InitialDependencies\ReportRelationsWithInternalModelSeeders;

final class RunSeeders extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(TypesOfActivitySeeders::class);
        $this->call(HeadQualificationSeeders::class);
        $this->call(AvailabilityInformationSeeders::class);
//        $this->call(FakeTourOperatorSeeders::class);
        $this->call(InitialDataForReportSeeders::class);
        $this->call(ReportSettingsSeeders::class);
        $this->call(ReportRelationsWithInternalModelSeeders::class);
        $this->call(TourOperatorsSeeder::class);
    }
}
