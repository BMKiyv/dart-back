<?php

namespace App\Modules\TourOperator\Models;

use App\Modules\Core\Models\BaseModel;
use App\Modules\Core\Traits\Eloquent\UsesUuid;
use App\Modules\Authorization\Models\RoleOfUser;

final class TourOperatorTheQualificationOfSupervisor extends BaseModel
{
    use UsesUuid;

    protected $primaryKey = 'uuid';

    public bool $usePresenter = false;

    protected $table = 'tour_operator_head_qualification_options';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "uuid",
        "title",
        "slug",
    ];

    protected $hidden = ['pivot'];
}
