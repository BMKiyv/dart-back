<?php

namespace App\Modules\Core\Models\GEO;

use App\Modules\Core\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Continent extends BaseModel
{
    public bool $usePresenter = false;

    protected $table = 'continents';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'name',
    ];

   public $timestamps = false;

   public function countries(): HasMany
   {
       return $this->hasMany(Country::class);
   }
}
