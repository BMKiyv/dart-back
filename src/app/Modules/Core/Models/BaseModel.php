<?php

namespace App\Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;
use App\Modules\Core\Traits\Eloquent\Relation;
use App\Modules\Core\Traits\Eloquent\Presenter;

/**
 * Class BaseModel
 *
 * Base active record class
 *
 * @package App\Modules\Common\Model
 */
abstract class BaseModel extends Model
{
    protected string $presenter = '';

    use Relation;
    use Presenter;
}
