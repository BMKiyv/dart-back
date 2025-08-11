<?php

namespace App\Modules\Hotel\Database\Seeders;

use App\Modules\Hotel\Models\Categorization\ApplicationSetting;
use App\Modules\Core\Database\Seeders\BaseSeeder;

final class ApplicationSettingsSeeders extends BaseSeeder
{
    protected string $moduleTitle = 'hotel_application_setting.for_model';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        if (ApplicationSetting::query()->exists()) {
            return;
        }

        ApplicationSetting::create($this->data);
    }
}
