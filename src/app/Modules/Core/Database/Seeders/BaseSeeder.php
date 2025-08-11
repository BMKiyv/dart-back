<?php

namespace App\Modules\Core\Database\Seeders;

use Illuminate\Database\Seeder;

abstract class BaseSeeder extends Seeder
{
    protected ?array $data;
    protected string $moduleTitle;

    public function __construct()
    {
        $this->data = $this->getDataForSeeders();
    }

    public function getDataForSeeders(): ?array
    {
        return config("seeder.{$this->moduleTitle}");
    }
}
