<?php

namespace App\Modules\TourOperator\Database\Seeders\InitialDependencies;

use App\Modules\TourOperator\Models\Report\ReportSetting;
use App\Modules\Core\Database\Seeders\BaseSeeder;

final class ReportSettingsSeeders extends BaseSeeder
{
    protected string $moduleTitle = 'tour_operator_report_setting';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        if (ReportSetting::query()->exists()) {
            return;
        }

        ReportSetting::create($this->data);
    }
}
