<?php

namespace App\Modules\Core\Models;

interface STD
{
    public function refresh();
    public function state();
    public function district();
    public function settlement();
    public function getAttribute(string $name);
}
